<x-guest-layout>
    <section class="mx-auto grid w-full max-w-6xl gap-10 lg:grid-cols-[1.1fr_.9fr]" x-data="{ role: '{{ old('role', request('role', 'customer')) }}' }">
        <div class="space-y-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl text-lg font-black text-white shadow-lg" style="background: linear-gradient(135deg, var(--brand), var(--brand-strong));">L</span>
                <span class="text-xl font-black" style="color: var(--ink);">LocalLingua</span>
            </a>

            <span class="theme-chip inline-flex items-center rounded-full px-4 py-1 text-xs font-black uppercase tracking-[0.2em]">{{ __('messages.portal_label') }}</span>
            <h1 class="text-4xl font-black" style="color: var(--ink);">{{ __('messages.register_title') }}</h1>
            <p class="text-base" style="color: var(--muted);">{{ __('messages.register_subtitle') }}</p>

            <div class="space-y-3">
                <p class="text-xs font-black uppercase tracking-[0.25em]" style="color: #aa9179;">{{ __('messages.choose_account') }}</p>
                <div class="grid gap-3 sm:grid-cols-2">
                    <button
                        type="button"
                        @click="role = 'customer'"
                        :class="role === 'customer' ? 'shadow-lg' : 'opacity-75'"
                        class="theme-panel rounded-xl p-4 text-left transition"
                    >
                        <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">{{ __('messages.account_customer') }}</p>
                        <p class="mt-2 text-sm" style="color: var(--muted);">{{ __('messages.account_customer_copy') }}</p>
                    </button>
                    <button
                        type="button"
                        @click="role = 'vendor'"
                        :class="role === 'vendor' ? 'shadow-lg' : 'opacity-75'"
                        class="theme-panel rounded-xl p-4 text-left transition"
                    >
                        <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">{{ __('messages.account_vendor') }}</p>
                        <p class="mt-2 text-sm" style="color: var(--muted);">{{ __('messages.account_vendor_copy') }}</p>
                    </button>
                </div>
            </div>

            <div class="theme-panel rounded-xl p-4">
                <p class="text-sm font-black uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.vendor_details_title') }}</p>
                <p class="mt-2 text-sm" style="color: var(--muted);">{{ __('messages.vendor_details_hint') }}</p>
            </div>
        </div>

        <div class="glass-panel rounded-2xl p-6 sm:p-8">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="role" x-model="role" value="{{ old('role', request('role', 'customer')) }}">

                <div>
                    <x-input-label for="name" :value="__('messages.name')" class="text-sm font-bold tracking-wide" />
                    <x-text-input id="name" class="mt-2 w-full rounded-lg border-transparent bg-white/80 px-4 py-3 text-sm shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('messages.email_address')" class="text-sm font-bold tracking-wide" />
                    <x-text-input id="email" class="mt-2 w-full rounded-lg border-transparent bg-white/80 px-4 py-3 text-sm shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="rounded-xl border p-4" style="border-color: var(--line); background: rgba(255, 252, 248, 0.74);" :class="role === 'vendor' ? 'block' : 'hidden'">
                    <p class="text-xs font-black uppercase tracking-[0.25em]" style="color: #aa9179;">{{ __('messages.vendor_details_title') }}</p>
                    <div class="mt-3">
                        <x-input-label for="store_name" :value="__('messages.store_name')" class="text-sm font-bold tracking-wide" />
                        <x-text-input id="store_name" class="mt-2 w-full rounded-lg border-transparent bg-white/80 px-4 py-3 text-sm shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]" type="text" name="store_name" :value="old('store_name')" />
                        <x-input-error :messages="$errors->get('store_name')" class="mt-2" />
                    </div>
                    <div class="mt-3">
                        <x-input-label for="region" :value="__('messages.region')" class="text-sm font-bold tracking-wide" />
                        <x-text-input id="region" class="mt-2 w-full rounded-lg border-transparent bg-white/80 px-4 py-3 text-sm shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]" type="text" name="region" :value="old('region')" />
                        <x-input-error :messages="$errors->get('region')" class="mt-2" />
                    </div>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <x-input-label for="location_lat" :value="__('messages.latitude')" class="text-sm font-bold tracking-wide" />
                            <x-text-input id="location_lat" class="mt-2 w-full rounded-lg border-transparent bg-white/80 px-4 py-3 text-sm shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]" type="text" name="location_lat" :value="old('location_lat')" />
                            <x-input-error :messages="$errors->get('location_lat')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="location_lng" :value="__('messages.longitude')" class="text-sm font-bold tracking-wide" />
                            <x-text-input id="location_lng" class="mt-2 w-full rounded-lg border-transparent bg-white/80 px-4 py-3 text-sm shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]" type="text" name="location_lng" :value="old('location_lng')" />
                            <x-input-error :messages="$errors->get('location_lng')" class="mt-2" />
                        </div>
                    </div>
                    <div class="mt-3">
                        <x-input-label for="bio" :value="__('messages.vendor_bio')" class="text-sm font-bold tracking-wide" />
                        <textarea id="bio" name="bio" rows="3" class="mt-2 w-full rounded-lg border-transparent bg-white/80 px-4 py-3 text-sm shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]">{{ old('bio') }}</textarea>
                        <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="password" :value="__('messages.password')" class="text-sm font-bold tracking-wide" />
                    <x-text-input id="password" class="mt-2 w-full rounded-lg border-transparent bg-white/80 px-4 py-3 text-sm shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" :value="__('messages.confirm_password')" class="text-sm font-bold tracking-wide" />
                    <x-text-input id="password_confirmation" class="mt-2 w-full rounded-lg border-transparent bg-white/80 px-4 py-3 text-sm shadow-sm focus:border-[var(--brand)] focus:ring-[var(--brand)]" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <button type="submit" class="pill-button w-full">
                    {{ __('messages.register_button') }}
                </button>

                <p class="text-center text-sm" style="color: var(--muted);">
                    {{ __('messages.already_registered') }}
                    <a href="{{ route('login') }}" class="font-bold" style="color: var(--brand-strong);">
                        {{ __('messages.login') }}
                    </a>
                </p>
            </form>
        </div>
    </section>
</x-guest-layout>
