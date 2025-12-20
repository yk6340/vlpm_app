<?php

declare(strict_types=1);

use App\Models\FacilitySetting;
use App\Models\User;
use function Livewire\Volt\{layout, mount, rules, state};

layout('components.layouts.app', [
    'title' => __('DailySummary 生成'),
]);

state([
    'facility_name' => '',
    'target_date' => '',
    'template' => '',
    'anonymize_mode' => false,
    'rows' => [],
    'output' => '',
]);

rules([
    'target_date' => ['required', 'date'],
]);

$rebuild = function (): void {
    $me = auth()->user();

    if ($me === null) {
        abort(403);
    }

    if (! in_array($me->role, ['admin', 'staff'], true)) {
        abort(403);
    }

    if ($me->facility_id === null) {
        abort(403);
    }

    $setting = FacilitySetting::query()
        ->with('facility')
        ->where('facility_id', $me->facility_id)
        ->first();

    $template = $setting?->summary_template;
    if ($template === null || trim($template) === '') {
        $template = "{date}\n{learner_name}: {summary}";
    }

    $this->facility_name = $setting?->facility?->name ?? '';
    $this->template = $template;
    $this->anonymize_mode = (bool) ($setting?->anonymize_mode ?? false);

    $learners = User::query()
        ->where('facility_id', $me->facility_id)
        ->where('role', 'learner')
        ->where('is_active', 1)
        ->orderBy('id')
        ->get();

    $this->rows = $learners->map(fn (User $u) => [
        'id' => $u->id,
        'name' => $u->name,
        'login_id' => $u->login_id,
        'learner_code' => $u->learner_code,
    ])->all();

    $lines = [];
    foreach ($this->rows as $r) {
        $learnerName = $this->anonymize_mode
            ? ($r['learner_code'] ?? $r['login_id'] ?? ('user#' . $r['id']))
            : $r['name'];

        $summary = '（仮）視聴:0 / 合格:0';

        $lines[] = strtr($template, [
            '{date}' => $this->target_date,
            '{learner_name}' => (string) $learnerName,
            '{summary}' => (string) $summary,
        ]);
    }

    $this->output = implode("\n\n", $lines);
};

mount(function () use ($rebuild): void {
    $this->target_date = now()->toDateString();
    $rebuild->call($this);
});

$generate = function () use ($rebuild): void {
    $this->validate();
    $rebuild->call($this);
};

?>

<div class="p-6 space-y-6">
    <div class="space-y-1">
        <h1 class="text-xl font-bold">DailySummary 生成（仮）</h1>
        <p class="text-sm text-gray-500">対象施設: {{ $facility_name }}</p>
        <p class="text-sm text-gray-500">匿名化モード: {{ $anonymize_mode ? 'ON' : 'OFF' }}</p>
    </div>

    <div class="flex items-end gap-3">
        <div class="space-y-1">
            <label class="block text-sm font-medium">対象日</label>
            <input type="date" wire:model.live="target_date" class="rounded border p-2 text-sm" />
            @error('target_date')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="button" wire:click="generate" class="rounded border px-4 py-2 text-sm">
            生成し直す
        </button>
    </div>

    <div class="space-y-2">
        <div class="flex items-center gap-3">
            <h2 class="text-sm font-semibold">出力</h2>
            <button
                type="button"
                class="rounded border px-3 py-1 text-sm"
                onclick="navigator.clipboard.writeText(document.getElementById('ds_output').value)"
            >
                クリップボードにコピー
            </button>
        </div>

        <textarea id="ds_output" class="w-full rounded border p-2 font-mono text-sm" rows="14" readonly>{{ $output }}</textarea>

        <p class="text-xs text-gray-500">
            ※今は仮summary。次の段階で「視聴/ミニテスト」集計に差し替える。
        </p>
    </div>
</div>
