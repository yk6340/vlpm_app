@php
    $me = auth()->user();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white text-zinc-900 dark:bg-zinc-800 dark:text-zinc-100">
    <div class="flex min-h-screen">
        {{-- 左：サイドバー --}}
        <flux:sidebar sticky stashable
            class="w-72 shrink-0 flex flex-col h-screen border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            {{-- 上：ロゴ + 閉じる（モバイル） --}}
            <div class="p-4 space-y-3">
                <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

                {{-- ロゴ（VLPM固定） --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2" wire:navigate>
                    <span class="h-8 w-8 rounded-lg bg-[#15244D]"></span>
                    <span class="font-semibold tracking-wide text-[#15244D]">VLPM</span>
                </a>
                </a>

                {{-- ログイン中表示（上に固定） --}}
                @if ($me)
                    <div
                        class="rounded-xl border border-zinc-200 bg-white p-3 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                        <div class="text-xs text-zinc-500">ログイン中</div>
                        <div class="font-medium leading-tight">{{ $me->name }}</div>
                        <div class="text-xs text-zinc-500 truncate">{{ $me->email }}</div>

                        <div class="mt-2 flex items-center gap-3">
                            <a href="{{ route('profile.edit') }}" class="underline" wire:navigate>設定</a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="underline">ログアウト</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            {{-- 中：メニュー（ここだけスクロール） --}}
            <div class="flex-1 overflow-y-auto px-3 pb-3">
                <flux:navlist variant="solid">
                    <flux:navlist.group :heading="__('Platform')" class="grid">
                        <flux:navlist.item icon="home" :href="route('dashboard')"
                            :current="request()->routeIs('dashboard')" wire:navigate>
                            {{ __('Dashboard') }}
                        </flux:navlist.item>
                    </flux:navlist.group>

                    @if ($me && in_array($me->role, ['staff', 'admin'], true))
                        <flux:navlist.group heading="スタッフ" class="grid">
                            <flux:navlist.item icon="clipboard-document-list" :href="route('staff.results.index')"
                                :current="request()->routeIs('staff.results.*')" wire:navigate>
                                利用者 進捗一覧
                            </flux:navlist.item>
                        </flux:navlist.group>
                    @endif

                    @if ($me && $me->role === 'learner')
                        <flux:navlist.group heading="利用者" class="grid">
                            <flux:navlist.item icon="play" :href="route('learning.videos.index')"
                                :current="request()->routeIs('learning.videos.*')" wire:navigate>
                                動画一覧
                            </flux:navlist.item>
                        </flux:navlist.group>
                    @endif
                </flux:navlist>
            </div>
        </flux:sidebar>

        {{-- 右：コンテンツ --}}
        <div class="flex-1 min-w-0">
            {{-- モバイル用ヘッダ（サイドバー開くボタン） --}}
            @if ($me)
                <flux:header class="lg:hidden">
                    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
                    <flux:spacer />
                </flux:header>
            @endif

            {{ $slot }}
        </div>
    </div>

    @fluxScripts
</body>

</html>
