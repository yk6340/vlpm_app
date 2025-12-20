<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\DB;
use function Livewire\Volt\{layout, mount, state};

layout('components.layouts.app', ['title' => __('利用者進捗状況')]);

state([
    'rows' => [],
    'totalTestVideos' => 0,
]);

mount(function (): void {
    $me = auth()->user();

    abort_unless($me !== null, 403);
    abort_unless(in_array($me->role, ['admin', 'staff'], true), 403);
    abort_unless($me->facility_id !== null, 403);

    $facilityId = (int) $me->facility_id;

    // 対象利用者（この施設の learner）
    $learners = User::query()
        ->where('facility_id', $facilityId)
        ->where('role', 'learner')
        ->orderBy('name')
        ->get(['id', 'name']);

    $learnerIds = $learners->pluck('id')->all();

    if (count($learnerIds) === 0) {
        $this->rows = [];
        $this->totalTestVideos = 0;
        return;
    }

    /**
     * 分母の定義を "画面でミニテストが出せる動画" に寄せる
     * - 施設の有効コースに紐づく
     * - 動画が有効
     * - 有効な設問がある
     * - 有効な選択肢が1つ以上ある
     */
    $testVideoIds = DB::table('courses')->join('course_videos', 'course_videos.course_id', '=', 'courses.id')->join('videos', 'videos.id', '=', 'course_videos.video_id')->join('test_questions', 'test_questions.video_id', '=', 'videos.id')->join('test_choices', 'test_choices.question_id', '=', 'test_questions.id')->where('courses.facility_id', $facilityId)->where('courses.is_active', 1)->where('videos.is_active', 1)->where('test_questions.is_active', 1)->where('test_choices.is_active', 1)->distinct()->pluck('videos.id')->all();

    $this->totalTestVideos = count($testVideoIds);

    if ($this->totalTestVideos === 0) {
        // ミニテスト付き動画がゼロなら、表は出すけど全部 0/0
        $this->rows = $learners
            ->map(function (User $u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'passed' => 0,
                    'passed_today' => 0,
                    'line' => sprintf('%s: 合格 0/0（+0）', $u->name),
                ];
            })
            ->all();
        return;
    }

    // 合格数：passed=1 の distinct(video_id)
    $passedByUser = DB::table('test_attempts')->select('user_id', DB::raw('COUNT(DISTINCT video_id) as cnt'))->whereIn('user_id', $learnerIds)->whereIn('video_id', $testVideoIds)->where('passed', 1)->groupBy('user_id')->pluck('cnt', 'user_id')->all();

    // 今日の新規合格：passed_at が今日の distinct(video_id)
    $today = now()->toDateString(); // 'YYYY-MM-DD'
    $passedTodayByUser = DB::table('test_attempts')->select('user_id', DB::raw('COUNT(DISTINCT video_id) as cnt'))->whereIn('user_id', $learnerIds)->whereIn('video_id', $testVideoIds)->where('passed', 1)->whereNotNull('passed_at')->whereDate('passed_at', $today)->groupBy('user_id')->pluck('cnt', 'user_id')->all();

    $total = (int) $this->totalTestVideos;

    $this->rows = $learners
        ->map(function (User $u) use ($passedByUser, $passedTodayByUser, $total) {
            $passed = (int) ($passedByUser[$u->id] ?? 0);
            $passedToday = (int) ($passedTodayByUser[$u->id] ?? 0);

            $line = sprintf('%s: 合格 %d/%d（+%d）', $u->name, $passed, $total, $passedToday);

            return [
                'id' => $u->id,
                'name' => $u->name,
                'passed' => $passed,
                'passed_today' => $passedToday,
                'line' => $line,
            ];
        })
        ->all();
});

?>

<div class="p-6 space-y-4">
    <h1 class="text-xl font-bold">合格状況（スタッフ）</h1>

    @if (count($rows) === 0)
        <div class="text-gray-500">利用者がいません</div>
    @else
        <div class="text-sm text-gray-600">
            合格の分母（有効なミニテスト付き動画数）: {{ $totalTestVideos }}
        </div>

        <div class="rounded border overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left p-3">利用者</th>
                        <th class="text-right p-3">合格</th>
                        <th class="text-right p-3">今日</th>
                        <th class="text-left p-3">コピペ用</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $r)
                        <tr class="border-t">
                            <td class="p-3">{{ $r['name'] }}</td>
                            <td class="p-3 text-right">{{ $r['passed'] }}/{{ $totalTestVideos }}</td>
                            <td class="p-3 text-right">+{{ $r['passed_today'] }}</td>
                            <td class="p-3">
                                <input type="text" class="w-full rounded border px-2 py-1"
                                    value="{{ $r['line'] }}" readonly onclick="this.select()" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
