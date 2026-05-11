@props(['product'])

<article class="product-card group">
    <a href="{{ route('products.show', $product->slug) }}" class="relative block aspect-[4/3] overflow-hidden" style="background: #efe5d8;">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-110" loading="lazy" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1607083206968-13611e3d76db?q=80&w=900&auto=format&fit=crop';">
        <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#4f3727]/75 to-transparent"></div>
        <div class="absolute left-3 top-3 rounded-full px-3 py-1 text-xs font-black shadow-sm backdrop-blur" style="background: rgba(255, 248, 241, 0.92); color: var(--brand-strong);">
            {{ $product->region ?? $product->vendor?->region ?? 'Local' }}
        </div>
        <div class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-black text-white shadow-sm backdrop-blur" style="background: rgba(67, 49, 38, 0.8);">
            ★ {{ number_format($product->averageRating(), 1) }}
        </div>
        <div class="absolute bottom-3 left-3 rounded-full px-3 py-1 text-sm font-black shadow-lg" style="background: var(--gold); color: var(--ink);">
            ₹{{ number_format($product->price, 2) }}
        </div>
    </a>

    <div class="flex min-h-[220px] flex-col p-5">
        <div class="mb-3 flex items-center justify-between gap-3">
            <span class="rounded-full px-3 py-1 text-xs font-black" style="background: rgba(126, 138, 82, 0.12); color: var(--accent);">
                {{ $product->category->name }}
            </span>
            <span class="text-xs font-bold" style="color: var(--muted);">{{ $product->stock }} {{ __('messages.stock_available') }}</span>
        </div>

        <a href="{{ route('products.show', $product->slug) }}">
            <h3 class="line-clamp-2 text-xl font-black leading-6 transition group-hover:opacity-90" style="color: var(--ink);">
                {{ $product->name }}
            </h3>
        </a>
        <p class="mt-3 line-clamp-3 flex-1 text-sm leading-6" style="color: var(--muted);">{{ $product->description }}</p>

        <div class="mt-4 flex items-center justify-between gap-3 border-t pt-4" style="border-color: var(--line);">
            <div class="min-w-0">
                <p class="truncate text-xs font-bold uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.verified_vendor') }}</p>
                <p class="truncate text-sm font-black" style="color: var(--ink);">{{ $product->vendor?->store_name ?? 'Local vendor' }}</p>
            </div>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button class="inline-flex h-11 w-11 items-center justify-center rounded-full text-white shadow-lg transition hover:-translate-y-1" style="background: linear-gradient(135deg, var(--brand), var(--brand-strong));" type="submit" aria-label="{{ __('messages.add_to_cart') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5m1.6 8h10m-8 8a1 1 0 100-2 1 1 0 000 2Zm8 0a1 1 0 100-2 1 1 0 000 2Z" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</article>
