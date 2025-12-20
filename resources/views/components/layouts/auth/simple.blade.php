@props([
    'title' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <title>{{ $title ? ($title . ' - ' . config('app.name')) : config('app.name') }}</title>
</head>

<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">
            {{-- ロゴ（VLPM + 左にメインカラー四角） --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3" wire:navigate>
                <span class="h-10 w-10 rounded-lg bg-[#15244D] shrink-0"></span>
                <span class="text-lg font-semibold tracking-wide text-[#15244D]">VLPM</span>
            </a>

            <div class="mt-8">
                {{ $slot }}
            </div>
        </div>
    </div>

    @fluxScripts
</body>
</html>
