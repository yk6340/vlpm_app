{{-- resources/views/dashboard.blade.php --}}
<x-layouts.app :title="__('Dashboard')">
    <div class="p-6 space-y-6">
        <div>
            <h1 class="text-xl font-bold">ダッシュボード</h1>
            <div class="text-sm text-gray-600">
                ログイン中: {{ auth()->user()->name ?? 'unknown' }}
                （role: {{ auth()->user()->role ?? 'unknown' }}）
            </div>
        </div>

        @php($me = auth()->user())

        {{-- 利用者 --}}
        @if ($me && $me->role === 'learner')
            <div class="rounded border p-4 space-y-3">
                <div class="font-semibold">利用者メニュー</div>
                <a href="{{ route('learning.videos.index') }}" class="inline-block rounded border px-4 py-2 text-sm">
                    動画一覧へ
                </a>
            </div>
        @endif

        {{-- スタッフ/管理者 --}}
        @if ($me && in_array($me->role, ['staff', 'admin'], true))
            <div class="rounded border p-4 space-y-3">
                <div class="font-semibold">スタッフメニュー</div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('staff.results.index') }}" class="inline-block rounded border px-4 py-2 text-sm">
                        利用者進捗一覧
                    </a>


                </div>
            </div>
        @endif

        {{-- 共通 --}}
        <div class="rounded border p-4 space-y-2">
            <div class="font-semibold">共通</div>
            <div class="text-sm text-gray-600">年末年始休暇 12/29-1/3</div>
        </div>
    </div>
</x-layouts.app>
