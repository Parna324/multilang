<x-app-layout>
    @php
        $heroImage = '/hero.png';
        $categoryImages = [
            'local-foods' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=900&auto=format&fit=crop',
            'handmade-crafts' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?q=80&w=900&auto=format&fit=crop',
            'spices-and-masalas' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?q=80&w=900&auto=format&fit=crop',
            'wellness' => 'https://images.unsplash.com/photo-1596178065887-1198b6148b2b?q=80&w=900&auto=format&fit=crop',
        ];
    @endphp

    <section class="relative overflow-hidden text-white">
        <img src="{{ $heroImage }}" alt="Warm premium local storefront aesthetic" class="absolute inset-0 h-full w-full object-cover" fetchpriority="high" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1200&auto=format&fit=crop';">
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(64,43,28,.72),rgba(64,43,28,.34)_42%,rgba(64,43,28,.08)_62%,rgba(64,43,28,.08)),radial-gradient(circle_at_18%_20%,rgba(255,250,245,.18),transparent_28%)]"></div>

        <div class="relative mx-auto grid min-h-[88vh] max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-[1.02fr_.98fr] lg:px-8">
            <div class="reveal-card">
                <p class="mb-5 inline-flex rounded-full border border-white/35 bg-white/12 px-4 py-2 text-sm font-black backdrop-blur">
                    {{ __('messages.language_market') }}
                </p>
                <h1 class="max-w-3xl text-5xl font-black leading-[1.02] tracking-normal sm:text-6xl lg:text-7xl">
                    LocalLingua Bazaar
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-white/88">{{ __('messages.discover_copy') }}</p>

                <div class="mt-7 grid max-w-2xl gap-3 sm:grid-cols-3">
                    <div class="theme-panel rounded-lg p-4 text-white">
                        <p class="text-2xl font-black">{{ $categories->count() }}+</p>
                        <p class="mt-1 text-xs font-bold text-white/70">{{ __('messages.categories') }}</p>
                    </div>
                    <div class="theme-panel rounded-lg p-4 text-white">
                        <p class="text-2xl font-black">{{ $featuredProducts->count() }}+</p>
                        <p class="mt-1 text-xs font-bold text-white/70">{{ __('messages.fresh_picks') }}</p>
                    </div>
                    <div class="theme-panel rounded-lg p-4 text-white">
                        <p class="text-2xl font-black">3</p>
                        <p class="mt-1 text-xs font-bold text-white/70">{{ __('messages.multi_language') }}</p>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#categories" class="pill-button">{{ __('messages.shop_by_category') }}</a>
                    <a href="{{ route('products.index', ['region' => 'Punjab']) }}" class="inline-flex items-center justify-center rounded-full border border-white/35 bg-white/10 px-5 py-3 text-sm font-black text-white backdrop-blur transition hover:-translate-y-0.5 hover:bg-white/20">
                        {{ __('messages.local_near_you') }}
                    </a>
                </div>
            </div>

            <div class="hidden lg:block">
                <div class="grid grid-cols-2 gap-4">
                    @foreach($featuredProducts->take(4) as $product)
                        <a href="{{ route('products.show', $product->slug) }}" class="floating-card group overflow-hidden rounded-lg border border-white/25 bg-white/10 p-3 shadow-2xl backdrop-blur transition hover:-translate-y-2 hover:bg-white/18" style="--float-delay: {{ $loop->index * 180 }}ms">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="aspect-[4/3] w-full rounded-md object-cover transition duration-700 group-hover:scale-105" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1607083206968-13611e3d76db?q=80&w=900&auto=format&fit=crop';">
                            <div class="pt-3">
                                <p class="text-xs font-black text-[#f3d3ad]">₹{{ number_format($product->price, 2) }}</p>
                                <h3 class="mt-1 line-clamp-1 font-black">{{ $product->name }}</h3>
                                <p class="mt-1 line-clamp-1 text-xs text-white/65">{{ $product->category->name }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="relative z-10 -mt-10 px-4 sm:px-6 lg:px-8">
        <form action="{{ route('products.index') }}" method="GET" class="glass-panel mx-auto grid max-w-6xl gap-3 rounded-lg p-4 sm:grid-cols-2 lg:grid-cols-5">
            <input name="q" type="search" placeholder="{{ __('messages.search_placeholder') }}" class="rounded-md border-slate-200 text-sm dark:border-slate-700 dark:bg-slate-950" value="{{ request('q') }}">
            <select name="category" class="rounded-md border-slate-200 text-sm dark:border-slate-700 dark:bg-slate-950">
                <option value="">{{ __('messages.all_categories') }}</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="language" class="rounded-md border-slate-200 text-sm dark:border-slate-700 dark:bg-slate-950">
                @foreach(config('languages') as $lang => $language)
                    <option value="{{ $lang }}" @selected(app()->getLocale() === $lang)>{{ $language }}</option>
                @endforeach
            </select>
            <input name="region" type="text" value="{{ request('region', 'Punjab') }}" class="rounded-md border-slate-200 text-sm dark:border-slate-700 dark:bg-slate-950" aria-label="Region">
            <button class="pill-button" type="submit">{{ __('messages.search') }}</button>
        </form>
    </section>

    <section id="categories" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="mb-8 max-w-3xl">
            <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">{{ __('messages.shop_by_category') }}</p>
            <h2 class="mt-2 text-4xl font-black tracking-normal" style="color: var(--ink);">{{ __('messages.curated_sections') }}</h2>
            <p class="mt-3" style="color: var(--muted);">{{ __('messages.category_copy') }}</p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="reveal-card group relative min-h-64 overflow-hidden rounded-lg text-white shadow-xl transition duration-500 hover:-translate-y-2 hover:shadow-2xl" style="--delay: {{ $loop->index * 90 }}ms; border: 1px solid rgba(126, 92, 63, 0.14);">
                    <img src="{{ $categoryImages[$category->slug] ?? 'https://images.unsplash.com/photo-1607083206968-13611e3d76db?q=80&w=900&auto=format&fit=crop' }}" alt="{{ $category->name }}" class="absolute inset-0 h-full w-full object-cover opacity-72 transition duration-700 group-hover:scale-110" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1607083206968-13611e3d76db?q=80&w=900&auto=format&fit=crop';">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#4b3425] via-[#4b3425]/36 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-5">
                        <p class="mb-2 inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-black backdrop-blur">{{ $category->products_count }} {{ __('messages.products') }}</p>
                        <h3 class="text-2xl font-black">{{ $category->name }}</h3>
                        <p class="mt-3 text-sm font-bold text-[#f3d3ad]">{{ __('messages.explore_category') }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section id="products" class="section-band py-18">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">{{ __('messages.featured') }}</p>
                    <h2 class="mt-2 text-4xl font-black tracking-normal" style="color: var(--ink);">{{ __('messages.products') }}</h2>
                </div>
                <a href="{{ route('products.index') }}" class="text-sm font-black" style="color: var(--brand-strong);">{{ __('messages.view_all_products') }}</a>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($featuredProducts->take(8) as $product)
                    <div class="reveal-card" style="--delay: {{ $loop->index * 70 }}ms">
                        <x-store-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @foreach($categories as $category)
        @if($category->products->count())
            <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">{{ __('messages.shop_by_category') }}</p>
                        <h2 class="mt-2 text-3xl font-black tracking-normal" style="color: var(--ink);">{{ $category->name }}</h2>
                    </div>
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-sm font-black" style="color: var(--brand-strong);">{{ __('messages.explore_category') }}</a>
                </div>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($category->products as $product)
                        <div class="reveal-card" style="--delay: {{ $loop->index * 80 }}ms">
                            <x-store-product-card :product="$product" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach

    <section class="section-band py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">{{ __('messages.nearby') }}</p>
                <h2 class="mt-2 text-4xl font-black tracking-normal" style="color: var(--ink);">{{ __('messages.local_near_you') }}</h2>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($nearbyProducts->take(8) as $product)
                    <div class="reveal-card" style="--delay: {{ $loop->index * 70 }}ms">
                        <x-store-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
