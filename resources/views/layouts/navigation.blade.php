<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b shadow-sm backdrop-blur-xl" style="border-color: var(--line); background: rgba(252, 246, 239, 0.82);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-lg font-black text-white shadow-lg" style="background: linear-gradient(135deg, var(--brand), var(--brand-strong));">L</span>
                    <span class="text-lg font-black tracking-normal" style="color: var(--ink);">LocalLingua</span>
                </a>

                <div class="hidden items-center gap-2 md:flex">
                    <a href="{{ route('home') }}" class="rounded-full px-4 py-2 text-sm font-bold transition {{ request()->routeIs('home') ? 'shadow-sm' : '' }}" style="{{ request()->routeIs('home') ? 'background: rgba(143, 106, 73, 0.14); color: var(--brand-strong);' : 'color: var(--muted);' }}">
                        {{ __('messages.home') }}
                    </a>
                    <a href="{{ route('products.index') }}" class="rounded-full px-4 py-2 text-sm font-bold transition {{ request()->routeIs('products.*') ? 'shadow-sm' : '' }}" style="{{ request()->routeIs('products.*') ? 'background: rgba(143, 106, 73, 0.14); color: var(--brand-strong);' : 'color: var(--muted);' }}">
                        {{ __('messages.products') }}
                    </a>
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="rounded-full px-4 py-2 text-sm font-bold transition" style="color: var(--muted);">
                            {{ auth()->user()->isAdmin() ? 'Admin' : __('messages.dashboard') }}
                        </a>
                    @endauth
                </div>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                <div class="flex rounded-full p-1" style="border: 1px solid var(--line); background: rgba(255, 252, 248, 0.74);">
                    @foreach(config('languages', []) as $lang => $language)
                        <a href="{{ route('lang.switch', $lang) }}" title="{{ $language }}" class="rounded-full px-3 py-1.5 text-xs font-black transition" style="{{ app()->getLocale() === $lang ? 'background: linear-gradient(135deg, var(--brand), var(--brand-strong)); color: #fffaf5;' : 'color: var(--muted);' }}">
                            {{ strtoupper($lang) }}
                        </a>
                    @endforeach
                </div>

                <button type="button" data-theme-toggle data-theme-manual="1" onclick="window.toggleTheme && window.toggleTheme()" class="inline-flex h-10 w-10 items-center justify-center rounded-full border transition hover:-translate-y-0.5" style="border-color: var(--line); background: rgba(255, 252, 248, 0.74); color: var(--muted); position: relative; z-index: 60; pointer-events: auto;" aria-label="Toggle dark mode">
                    <span data-theme-icon>☾</span>
                </button>

                <a href="{{ route('cart.index') }}" class="relative inline-flex h-10 w-10 items-center justify-center rounded-full text-white transition hover:-translate-y-0.5" style="background: linear-gradient(135deg, var(--brand), var(--brand-strong));">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5m1.6 8h10m-8 8a1 1 0 100-2 1 1 0 000 2Zm8 0a1 1 0 100-2 1 1 0 000 2Z" />
                    </svg>
                    @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
                    @if($cartCount > 0)
                        <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full px-1 text-xs font-black text-white" style="background: var(--accent);">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                    <a href="{{ route('profile.edit') }}" class="rounded-full border px-4 py-2 text-sm font-bold transition" style="border-color: var(--line); color: var(--ink); background: rgba(255, 252, 248, 0.55);">{{ Auth::user()->name }}</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full border px-4 py-2 text-sm font-bold transition" style="border-color: var(--line); color: var(--ink); background: rgba(255, 252, 248, 0.55);">{{ __('messages.login') }}</a>
                @endauth
            </div>

            <button @click="open = ! open" class="inline-flex h-10 w-10 items-center justify-center rounded-full border md:hidden" style="border-color: var(--line); color: var(--ink); background: rgba(255, 252, 248, 0.55);" aria-label="Open menu">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t px-4 py-4 md:hidden" style="border-color: var(--line); background: rgba(250, 243, 234, 0.96);">
        <div class="flex flex-col gap-2">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-bold" style="color: var(--ink);">{{ __('messages.home') }}</a>
            <a href="{{ route('products.index') }}" class="rounded-lg px-3 py-2 text-sm font-bold" style="color: var(--ink);">{{ __('messages.products') }}</a>
            <a href="{{ route('cart.index') }}" class="rounded-lg px-3 py-2 text-sm font-bold" style="color: var(--ink);">{{ __('messages.cart') }}</a>
            <div class="mt-2 flex gap-2">
                @foreach(config('languages', []) as $lang => $language)
                    <a href="{{ route('lang.switch', $lang) }}" class="rounded-full px-3 py-1.5 text-xs font-black" style="{{ app()->getLocale() === $lang ? 'background: linear-gradient(135deg, var(--brand), var(--brand-strong)); color: #fffaf5;' : 'background: rgba(255, 252, 248, 0.74); color: var(--muted); border: 1px solid var(--line);' }}">{{ strtoupper($lang) }}</a>
                @endforeach
            </div>
        </div>
    </div>
</nav>
