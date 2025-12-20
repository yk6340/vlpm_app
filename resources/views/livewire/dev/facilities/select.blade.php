<?php

declare(strict_types=1);

use App\Models\Facility;
use function Livewire\Volt\{state, mount, layout};

layout('components.layouts.app', [
    'title' => __('施設一覧'),
]);

state([
    'rows' => [],
]);

mount(function (): void {
    $this->rows = Facility::query()
        ->with('settings')
        ->orderBy('id')
        ->get()
        ->map(fn (Facility $f) => [
            'id' => $f->id,
            'code' => $f->code,
            'name' => $f->name,
            'is_active' => (bool) $f->is_active,
            'has_settings' => $f->settings !== null,
        ])
        ->all();
});
?>

<div class="p-6 space-y-4">
    <h1 class="text-xl font-bold">施設一覧</h1>

    <table class="min-w-full border">
        <thead>
            <tr class="border-b">
                <th class="p-2 text-left">ID</th>
                <th class="p-2 text-left">code</th>
                <th class="p-2 text-left">name</th>
                <th class="p-2 text-left">active</th>
                <th class="p-2 text-left">settings</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $r)
                <tr class="border-b">
                    <td class="p-2">{{ $r['id'] }}</td>
                    <td class="p-2">{{ $r['code'] }}</td>
                    <td class="p-2">{{ $r['name'] }}</td>
                    <td class="p-2">{{ $r['is_active'] ? '1' : '0' }}</td>
                    <td class="p-2">{{ $r['has_settings'] ? 'yes' : 'no' }}</td>
                </tr>
            @empty
                <tr>
                    <td class="p-2" colspan="5">データなし</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

