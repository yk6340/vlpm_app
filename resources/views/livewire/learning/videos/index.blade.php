<?php

declare(strict_types=1);

use App\Models\Course;
use App\Models\VideoWatch;
use Illuminate\Support\Carbon;
use function Livewire\Volt\{layout, mount, state};

layout('components.layouts.app', ['title' => __('動画一覧')]);

state([
    'courses' => [],
    'completedMap' => [],
]);

mount(function (): void {
    $user = auth()->user();

    abort_unless($user !== null, 403);
    abort_unless($user->role === 'learner', 403);
    abort_unless($user->facility_id !== null, 403);

    // 完了Map（video_id => bool）
    $this->completedMap = VideoWatch::query()->where('user_id', $user->id)->pluck('is_completed', 'video_id')->map(fn($v) => (bool) $v)->all();

    // コース + 動画
    $this->courses = Course::query()
        ->where('facility_id', $user->facility_id)
        ->where('is_active', true)
        ->with([
            'videos' => function ($q) {
                $q->where('videos.is_active', true)->orderBy('course_videos.sort_order');
            },
        ])
        ->orderBy('id')
        ->get()
        ->map(
            fn(Course $c) => [
                'id' => $c->id,
                'title' => $c->title,
                'videos' => $c->videos
                    ->map(
                        fn($v) => [
                            'id' => $v->id,
                            'title' => $v->title,
                        ],
                    )
                    ->all(),
            ],
        )
        ->all();
});

$markCompleted = function (int $videoId): void {
    $user = auth()->user();

    abort_unless($user !== null, 403);
    abort_unless($user->role === 'learner', 403);

    $now = Carbon::now();

    VideoWatch::query()->updateOrCreate(
        ['user_id' => $user->id, 'video_id' => $videoId],
        [
            'last_watched_at' => $now,
            'is_completed' => true,
            'completed_at' => $now,
        ],
    );

    // 画面反映（ここが大事）
    $this->completedMap[$videoId] = true;
};

?>

<div class="p-6 space-y-6">
    <h1 class="text-xl font-bold">動画一覧</h1>
    <div class="text-sm text-gray-600">コースを開いて、動画を選んでください。</div>

    @forelse ($courses as $course)
        @php
            $videos = $course['videos'] ?? [];
            $total = count($videos);
            $doneCount = 0;

            foreach ($videos as $vv) {
                if (!empty($completedMap[$vv['id']] ?? false)) {
                    $doneCount++;
                }
            }

            $blocks = $total > 0 ? min(10, (int) floor(($doneCount * 10) / $total)) : 0;
            $percent = $total > 0 ? (int) floor(($doneCount * 100) / $total) : 0;
        @endphp

        <div class="rounded border p-4 space-y-3" wire:key="course-{{ $course['id'] }}">
            <div class="space-y-2">
                <div class="flex items-baseline justify-between">
                    <div class="font-semibold">{{ $course['title'] }}</div>
                    <div class="text-sm text-gray-500">
                        {{ $doneCount }}/{{ $total }} 完了（{{ $percent }}%）
                    </div>
                </div>

                <div class="flex gap-1">
                    @for ($i = 1; $i <= 10; $i++)
                        <div @class([
                            'h-2 w-6 rounded border',
                            'bg-neutral-200/40 dark:bg-neutral-800/40' => $i > $blocks,
                            'bg-neutral-900 dark:bg-neutral-100' => $i <= $blocks,
                        ])></div>
                    @endfor
                </div>
            </div>

            <div class="space-y-2">
                @foreach ($videos as $v)
                    @php($done = !empty($completedMap[$v['id']] ?? false))

                    <div class="flex items-center justify-between gap-3 rounded border p-2"
                        wire:key="video-{{ $course['id'] }}-{{ $v['id'] }}">
                        <div class="space-y-1">
                            <a href="{{ route('learning.videos.show', $v['id']) }}" class="font-medium underline">
                                {{ $v['title'] }}
                            </a>
                            <div class="text-sm text-gray-500">状態: {{ $done ? '完了' : '未完了' }}</div>
                        </div>

                        {{-- <button type="button" class="rounded border px-3 py-2 text-sm disabled:opacity-50"
                            wire:click="markCompleted({{ $v['id'] }})" @disabled($done)>
                            完了にする
                        </button> --}}
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="text-gray-500">動画がありません</div>
    @endforelse
</div>

@once
    <script>
        // ブラウザ戻るで一覧がキャッシュ復元された時、最新状態にする
        window.addEventListener('pageshow', (e) => {
            if (e.persisted) window.location.reload();
        });
    </script>
@endonce
