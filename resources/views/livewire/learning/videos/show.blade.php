<?php

declare(strict_types=1);

use App\Models\Course;
use App\Models\TestAttempt;
use App\Models\TestChoice;
use App\Models\TestQuestion;
use App\Models\Video;
use App\Models\VideoWatch;
use Illuminate\Support\Carbon;
use function Livewire\Volt\{layout, mount, state};

layout('components.layouts.app', ['title' => __('動画')]);

state([
    'videoId' => null,
    'videoTitle' => '',
    'videoUrl' => null,

    'miniTestReady' => false,

    'questionId' => null,
    'questionText' => '',
    'choices' => [],

    // defer: 選ぶたび通信しない
    'selectedChoiceId' => null,

    'resultMessage' => null,
    'passed' => false,
]);

mount(function (Video $video): void {
    $user = auth()->user();

    abort_unless($user !== null, 403);
    abort_unless($user->role === 'learner', 403);
    abort_unless($user->facility_id !== null, 403);

    // この動画が「自施設の有効コースに紐づく」かチェック
    $allowed = Course::query()->where('facility_id', $user->facility_id)->where('is_active', true)->whereHas('videos', fn($q) => $q->where('videos.id', $video->id))->exists();

    abort_unless($allowed, 403);

    $this->videoId = $video->id;
    $this->videoTitle = $video->title;
    $this->videoUrl = $video->url;

    // 既に合格済みか？
    $alreadyPassed = TestAttempt::query()->where('user_id', $user->id)->where('video_id', $video->id)->where('passed', true)->exists();

    $this->passed = $alreadyPassed;
    $this->resultMessage = $alreadyPassed ? '合格済みです。' : null;

    // MVP: 1動画 = 1問（最初の有効な1問）
    $q = TestQuestion::query()->where('video_id', $video->id)->where('is_active', true)->orderBy('sort_order')->first();

    if ($q === null) {
        $this->miniTestReady = false;
        $this->questionId = null;
        $this->questionText = 'ミニテスト準備中';
        $this->choices = [];
        return;
    }

    $this->questionId = $q->id;
    $this->questionText = $q->prompt;

    $choices = TestChoice::query()->where('question_id', $q->id)->where('is_active', true)->orderBy('sort_order')->get()->map(fn(TestChoice $c) => ['id' => $c->id, 'label' => $c->label])->all();

    if (count($choices) === 0) {
        $this->miniTestReady = false;
        $this->questionText = 'ミニテスト準備中';
        $this->choices = [];
        return;
    }

    $this->miniTestReady = true;
    $this->choices = $choices;
});

$submitAnswer = function (): void {
    $user = auth()->user();

    abort_unless($user !== null, 403);
    abort_unless($user->role === 'learner', 403);
    abort_unless($this->videoId !== null, 400);
    abort_unless($this->questionId !== null, 400);

    if ($this->passed) {
        return;
    }

    // 未選択ガード（defer なのでここで判定）
    $choiceId = (int) ($this->selectedChoiceId ?? 0);
    if ($choiceId <= 0) {
        $this->resultMessage = '選択肢を選んでから「回答する」を押してください。';
        return;
    }

    $choice = TestChoice::query()->where('id', $choiceId)->where('question_id', $this->questionId)->where('is_active', true)->first();

    if ($choice === null) {
        $this->resultMessage = '選択肢が不正です（再読み込みしてもう一度）。';
        return;
    }

    $now = Carbon::now();
    $isCorrect = (bool) $choice->is_correct;

    // unique(user_id, video_id) 対策：updateOrCreate
    TestAttempt::query()->updateOrCreate(
        ['user_id' => $user->id, 'video_id' => $this->videoId],
        [
            'question_id' => $this->questionId,
            'selected_choice_id' => $choiceId,
            'passed' => $isCorrect,
            'attempted_at' => $now,
            'passed_at' => $isCorrect ? $now : null,
        ],
    );

    if ($isCorrect) {
        // 合格 = 動画完了扱い
        VideoWatch::query()->updateOrCreate(
            ['user_id' => $user->id, 'video_id' => $this->videoId],
            [
                'last_watched_at' => $now,
                'is_completed' => true,
                'completed_at' => $now,
            ],
        );

        $this->passed = true;
        $this->resultMessage = '正解！ 合格です。';
    } else {
        $this->resultMessage = '不正解… もう一度やってみよう。';
    }
};

?>

<div class="p-6">

    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('learning.videos.index') }}" class="text-sm underline text-gray-600">
            ← 一覧に戻る
        </a>

        <h1 class="text-xl font-bold text-brand-900">{{ $videoTitle }}</h1>

        {{-- 動画 --}}
        @if ($videoUrl)
            <div class="mx-auto w-full max-w-[640px] rounded border p-4">
                <video controls playsinline class="w-full aspect-video rounded-lg bg-black">
                    <source src="{{ asset(ltrim($videoUrl, '/')) }}" type="video/mp4">
                    このブラウザは動画再生に対応していません。
                </video>
            </div>
        @else
            <div class="text-gray-500">動画URL未設定</div>
        @endif


        {{-- ミニテスト --}}
        <div class="rounded border bg-white p-4 space-y-4">
            <div class="font-semibold text-brand-900">ミニテスト</div>

            @if ($resultMessage)
                <div class="rounded border px-3 py-2 text-sm">
                    {{ $resultMessage }}
                </div>
            @endif

            @if (!$miniTestReady)
                <div class="text-gray-500">ミニテスト準備中</div>
            @else
                <div class="space-y-3">
                    <div class="font-medium">{{ $questionText }}</div>

                    <form wire:submit.prevent="submitAnswer" class="space-y-3">
                        <div class="space-y-2">
                            @foreach ($choices as $c)
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="choice" value="{{ $c['id'] }}"
                                        wire:model.defer="selectedChoiceId" @disabled($passed) />
                                    <span>{{ $c['label'] }}</span>
                                </label>
                            @endforeach
                        </div>

                        <button type="submit"
                            class="rounded bg-brand-900 px-4 py-2 text-sm text-white disabled:opacity-50 hover:bg-brand-700"
                            @disabled($passed)>
                            回答する
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
