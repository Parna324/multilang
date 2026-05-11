<x-app-layout>
    <section class="relative overflow-hidden px-4 py-14 text-white sm:px-6 lg:px-8">
        <img src="/hero.png" alt="Editorial background" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(64,43,28,.82),rgba(64,43,28,.58)_45%,rgba(64,43,28,.35))]"></div>
        <div class="mx-auto max-w-7xl">
            <div class="relative">
            <p class="text-sm font-black uppercase tracking-widest text-[#f1d0ad]">{{ __('messages.products') }}</p>
            <h1 class="mt-2 text-4xl font-black tracking-normal sm:text-5xl">{{ __('messages.all_products') }}</h1>
            <form action="{{ route('products.index') }}" method="GET" class="mt-8 grid gap-3 rounded-lg border border-white/15 bg-white/10 p-4 backdrop-blur md:grid-cols-5">
                <input name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('messages.search_placeholder') }}" class="rounded-md border-white/20 bg-white text-sm text-slate-950">
                <select name="category" class="rounded-md border-white/20 bg-white text-sm text-slate-950">
                    <option value="">{{ __('messages.all_categories') }}</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <input name="min_price" type="number" value="{{ request('min_price') }}" placeholder="Min ₹" class="rounded-md border-white/20 bg-white text-sm text-slate-950">
                <input name="max_price" type="number" value="{{ request('max_price') }}" placeholder="Max ₹" class="rounded-md border-white/20 bg-white text-sm text-slate-950">
                <button class="pill-button" type="submit">{{ __('messages.search') }}</button>
            </form>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[260px_1fr]">
            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="theme-panel rounded-lg p-5">
                    <h2 class="text-lg font-black" style="color: var(--ink);">{{ __('messages.categories') }}</h2>
                    <div class="mt-4 flex flex-wrap gap-2 lg:flex-col">
                        <a href="{{ route('products.index') }}" class="rounded-full px-4 py-2 text-sm font-bold transition" style="{{ !request('category') ? 'background: linear-gradient(135deg, var(--brand), var(--brand-strong)); color: #fffaf5;' : 'background: rgba(255,252,248,.82); color: var(--muted); border: 1px solid var(--line);' }}">
                            {{ __('messages.all_products') }}
                        </a>
                        @foreach($categories as $category)
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="rounded-full px-4 py-2 text-sm font-bold transition" style="{{ request('category') === $category->slug ? 'background: linear-gradient(135deg, var(--brand), var(--brand-strong)); color: #fffaf5;' : 'background: rgba(255,252,248,.82); color: var(--muted); border: 1px solid var(--line);' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            <div>
                @if(session('error'))
                    <div class="mb-4 rounded-lg border px-4 py-3" style="border-color: #d0b08d; background: #fff5eb; color: #8c5330;">{{ session('error') }}</div>
                @endif

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse($products as $product)
                        <x-store-product-card :product="$product" />
                    @empty
                        <div class="theme-panel rounded-lg p-8" style="color: var(--muted);">
                            No products found.
                        </div>
                    @endforelse
                </div>

                <div class="mt-10">
                    {{ $products->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
