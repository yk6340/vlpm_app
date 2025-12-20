<?php

declare(strict_types=1);

use App\Models\User;
use function Livewire\Volt\{state, mount, computed, layout};

layout('components.layouts.app', [
    'title' => __('ユーザー一覧'),
]);

state([
    'scope' => 'mine', // mine | all
]);

mount(function (): void {
    // admin以外は強制で自施設のみ（サーバ側でロック）
    if (! auth()->user()->isAdmin()) {
        $this->scope = 'mine';
    }
});

$rows = computed(function (): array {
    $query = User::query()
        ->with('facility')
        ->orderBy('id');

    $me = auth()->user();

    // admin以外は必ず自施設スコープ
    $forceMine = ! $me->isAdmin();
    $effectiveScope = $forceMine ? 'mine' : $this->scope;

    if ($effectiveScope === 'mine') {
        $query->where('facility_id', $me->facility_id);
    }

    return $query->get()->map(fn (User $u) => [
        'id' => $u->id,
        'name' => $u->name,
        'email' => $u->email,
        'facility_id' => $u->facility_id,
        'facility' => $u->facility?->name,
        'role' => $u->role,
        'login_id' => $u->login_id,
        'is_active' => (bool) $u->is_active,
    ])->all();
});
?>

<div class="p-6 space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold">ユーザー一覧</h1>

        <div class="flex items-center gap-2">
            <span class="text-sm text-gray-500">表示範囲</span>

            <select
                wire:model.live="scope"
                class="rounded border px-2 py-1"
                @disabled(!auth()->user()->isAdmin())
            >
                <option value="mine">自施設のみ</option>
                @if(auth()->user()->isAdmin())
                    <option value="all">全施設</option>
                @endif
            </select>
        </div>
    </div>

    <table class="min-w-full border">
        <thead>
            <tr class="border-b">
                <th class="p-2 text-left">ID</th>
                <th class="p-2 text-left">name</th>
                <th class="p-2 text-left">email</th>
                <th class="p-2 text-left">facility</th>
                <th class="p-2 text-left">role</th>
                <th class="p-2 text-left">login_id</th>
                <th class="p-2 text-left">active</th>
            </tr>
        </thead>
        <tbody>
            @forelse($this->rows as $r)
                <tr class="border-b">
                    <td class="p-2">{{ $r['id'] }}</td>
                    <td class="p-2">{{ $r['name'] }}</td>
                    <td class="p-2">{{ $r['email'] }}</td>
                    <td class="p-2">{{ $r['facility'] ?? '-' }}</td>
                    <td class="p-2">{{ $r['role'] }}</td>
                    <td class="p-2">{{ $r['login_id'] ?? '-' }}</td>
                    <td class="p-2">{{ $r['is_active'] ? '1' : '0' }}</td>
                </tr>
            @empty
                <tr>
                    <td class="p-2" colspan="7">データなし</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="text-sm text-gray-500">
        admin以外は自施設のみ固定。
    </p>
</div>
