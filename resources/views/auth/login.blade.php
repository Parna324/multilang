<x-guest-layout>
    <section class="mx-auto grid w-full max-w-5xl gap-10 lg:grid-cols-[1.05fr_.95fr]">
        <div class="space-y-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl text-lg font-black text-white shadow-lg" style="background: linear-gradient(135deg, var(--brand), var(--brand-strong));">L</span>
                <span class="text-xl font-black" style="color: var(--ink);">LocalLingua</span>
            </a>

            <span class="theme-chip inline-flex items-center rounded-full px-4 py-1 text-xs font-black uppercase tracking-[0.2em]">{{ __('messages.portal_label') }}</span>
            <h1 class="text-4xl font-black" style="color: var(--ink);">{{ __('messages.login_title') }}</h1>
            <p class="text-base" style="color: var(--muted);">{{ __('messages.login_subtitle') }}</p>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="theme-panel rounded-xl p-4">
                    <p class="text-sm font-black uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.customer_login_title') }}</p>
                    <p class="mt-3 text-sm" style="color: var(--muted);">{{ __('messages.customer_login_copy') }}</p>
                </div>
                <div class="theme-panel rounded-xl p-4">
                    <p class="text-sm font-black uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.vendor_login_title') }}</p>
                    <p class="mt-3 text-sm" style="color: var(--muted);">{{ __('messages.vendor_login_copy') }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('register') }}" class="pill-button">{{ __('messages.create_account') }}</a>
                <a href="{{ route('register', ['role' => 'vendor']) }}" class="rounded-full border px-5 py-3 text-sm font-bold transition" style="border-color: var(--line); color: var(--ink); background: rgba(255, 252, 248, 0.74);">
                    {{ __('messages.create_vendor_account') }}
                </a>
            </div>
        </div>

        <div class="glass-panel rounded-2xl p-6 sm:p-8">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('messages.email_address')" class="text-sm font-bold tracking-wide" />
                    <x-text-input
                        id="email"
                        class="mt-2 w-full rounded-lg border-transparent bg-white/80 px-4 py-3 text-sm shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('messages.password')" class="text-sm font-bold tracking-wide" />
                    <x-text-input
                        id="password"
                        class="mt-2 w-full rounded-lg border-transparent bg-white/80 px-4 py-3 text-sm shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <label for="remember_me" class="inline-flex items-center gap-2 text-sm" style="color: var(--muted);">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[var(--brand)] shadow-sm focus:ring-[var(--brand)]" name="remember">
                        <span>{{ __('messages.remember_me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-bold" style="color: var(--brand-strong);" href="{{ route('password.request') }}">
                            {{ __('messages.forgot_password') }}
                        </a>
                    @endif
                </div>

                <button type="submit" class="pill-button w-full">
                    {{ __('messages.log_in') }}
                </button>

                <p class="text-center text-sm" style="color: var(--muted);">
                    {{ __('messages.no_account') }}
                    <a href="{{ route('register') }}" class="font-bold" style="color: var(--brand-strong);">
                        {{ __('messages.register') }}
                    </a>
                </p>
            </form>
        </div>
    </section>
</x-guest-layout>
