<x-layouts.auth>
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="__('ログイン')"
            :description="__('メールアドレスとパスワードを入力してください')"
        />

        <!-- Session Status -->
        <x-auth-session-status class="text-center text-sm" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('eメールアドレス')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('パスワード')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link
                        class="absolute top-0 end-0 text-sm text-[#15244D] hover:text-[#15244D]/80"
                        :href="route('password.request')"
                        wire:navigate
                    >
                        {{ __('パスワードが分からなくなったとき') }}
                    </flux:link>
                @endif
            </div>

            {{-- <!-- Remember Me -->
            <flux:checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" /> --}}

            <div class="flex items-center justify-end">
                {{-- primaryは維持しつつ、色だけ上書き（壊れにくい） --}}
                <flux:button
                    variant="primary"
                    type="submit"
                    class="w-full bg-[#15244D] text-white hover:bg-[#15244D]/90 focus-visible:ring-2 focus-visible:ring-[#15244D]/40"
                    data-test="login-button"
                >
                    {{ __('ログインする') }}
                </flux:button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
                <span>{{ __('アカウントを持っていないときは こちらから') }}</span>
                <flux:link
                    class="text-[#15244D] hover:text-[#15244D]/80"
                    :href="route('register')"
                    wire:navigate
                >
                    {{ __('アカウント作成') }}
                </flux:link>
            </div>
        @endif
    </div>
</x-layouts.auth>
