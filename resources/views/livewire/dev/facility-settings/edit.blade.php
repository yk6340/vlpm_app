<?php

declare(strict_types=1);

use App\Models\FacilitySetting;
use function Livewire\Volt\{computed, layout, mount, rules, state};

layout('components.layouts.app', [
    'title' => __('施設設定'),
]);

state([
    'facility_name' => '',
    'summary_template' => '',
    'anonymize_mode' => false,
    'updated_by' => null,
    'updated_at' => null,
]);

$canEdit = computed(function (): bool {
    return auth()->user()->isAdmin();
});

rules([
    'summary_template' => ['nullable', 'string', 'max:5000'],
    'anonymize_mode' => ['required', 'boolean'],
]);

mount(function (): void {
    $me = auth()->user();

    if ($me->facility_id === null) {
        abort(403);
    }

    $setting = FacilitySetting::query()
        ->with(['facility', 'updatedBy'])
        ->where('facility_id', $me->facility_id)
        ->first();

    if ($setting === null) {
        // 施設設定が無い場合は作っておく（編集はadminだけ）
        $setting = FacilitySetting::query()->create([
            'facility_id' => $me->facility_id,
            'summary_template' => null,
            'anonymize_mode' => false,
            'updated_by' => null,
        ]);

        $setting->load(['facility', 'updatedBy']);
    }

    $this->facility_name = $setting->facility?->name ?? '';
    $this->summary_template = $setting->summary_template ?? '';
    $this->anonymize_mode = (bool) $setting->anonymize_mode;
    $this->updated_by = $setting->updatedBy?->name;
    $this->updated_at = $setting->updated_at?->format('Y-m-d H:i:s');
});

$save = function (): void {
    if (! $this->canEdit) {
        abort(403);
    }

    $validated = $this->validate();

    $me = auth()->user();
    $now = now();

    FacilitySetting::query()
        ->where('facility_id', $me->facility_id)
        ->update([
            'summary_template' => $validated['summary_template'],
            'anonymize_mode' => (bool) $validated['anonymize_mode'],
            'updated_by' => $me->id,
            'updated_at' => $now,
        ]);

    $this->updated_by = $me->name;
    $this->updated_at = $now->format('Y-m-d H:i:s');

    session()->flash('status', '施設設定を保存しました。');
};
?>

<div class="p-6 space-y-6">
    <div class="space-y-1">
        <h1 class="text-xl font-bold">施設設定</h1>
        <p class="text-sm text-gray-500">対象施設: {{ $facility_name }}</p>
        <p class="text-sm text-gray-500">最終更新: {{ $updated_at ?? '-' }} / 更新者: {{ $updated_by ?? '-' }}</p>
    </div>

    @if (session('status'))
        <div class="rounded border p-3 text-sm">
            {{ session('status') }}
        </div>
    @endif

    <div class="space-y-2">
        <label class="block text-sm font-medium">DailySummary テンプレート</label>

        <textarea
            wire:model.live="summary_template"
            class="w-full rounded border p-2 font-mono text-sm"
            rows="10"
            @disabled(! $this->canEdit)
        ></textarea>

        <p class="text-xs text-gray-500">
            ※ここは後で「{date}」「{learner_name}」「{summary}」みたいな置換を実装する想定。
        </p>

        @error('summary_template')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-2">
        <input
            type="checkbox"
            wire:model.live="anonymize_mode"
            class="rounded border"
            @disabled(! $this->canEdit)
        />
        <span class="text-sm">匿名化モード（出力時に氏名を伏せる）</span>

        @error('anonymize_mode')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-3">
        @if ($this->canEdit)
            <button
                type="button"
                wire:click="save"
                class="rounded border px-4 py-2 text-sm"
            >
                保存
            </button>
        @else
            <p class="text-sm text-gray-500">※編集は admin のみ可能</p>
        @endif
    </div>
</div>
