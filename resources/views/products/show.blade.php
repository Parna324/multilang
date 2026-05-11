<x-app-layout>
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 rounded-lg border px-4 py-3" style="border-color: #d5bf9e; background: #fff6ec; color: #7c5a3e;">{{ session('success') }}</div>
        @endif

        <div class="grid overflow-hidden rounded-lg border shadow-2xl lg:grid-cols-2" style="border-color: var(--line); background: rgba(255, 249, 242, 0.92); box-shadow: 0 24px 60px -34px var(--shadow);">
            <div class="relative min-h-[420px]" style="background: #efe3d6;">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="absolute inset-0 h-full w-full object-cover" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1607083206968-13611e3d76db?q=80&w=900&auto=format&fit=crop';">
                <div class="absolute left-5 top-5 rounded-full px-4 py-2 text-sm font-black shadow-lg backdrop-blur" style="background: rgba(255, 248, 241, 0.92); color: var(--brand-strong);">
                    {{ $product->region ?? $product->vendor?->region ?? 'Local' }}
                </div>
            </div>

            <div class="p-6 sm:p-10 lg:p-12">
                <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">{{ $product->category->name }}</p>
                <h1 class="mt-3 text-4xl font-black leading-tight tracking-normal" style="color: var(--ink);">{{ $product->name }}</h1>
                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <span class="rounded-full px-4 py-2 text-2xl font-black" style="background: var(--gold); color: var(--ink);">₹{{ number_format($product->price, 2) }}</span>
                    <span class="rounded-full px-4 py-2 text-sm font-black" style="background: rgba(255, 248, 241, 0.82); color: var(--brand-strong);">★ {{ number_format($product->averageRating(), 1) }}</span>
                    <span class="rounded-full px-4 py-2 text-sm font-black" style="background: rgba(126, 138, 82, 0.12); color: var(--accent);">{{ $product->stock }} {{ __('messages.stock_available') }}</span>
                </div>

                <p class="mt-7 text-base leading-8" style="color: var(--muted);">{{ $product->description }}</p>

                <div class="mt-8 rounded-lg border p-4" style="border-color: var(--line); background: rgba(255, 251, 246, 0.78);">
                    <p class="text-xs font-black uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.verified_vendor') }}</p>
                    <p class="mt-1 text-lg font-black" style="color: var(--ink);">{{ $product->vendor?->store_name ?? 'Local vendor' }}</p>
                    <p class="text-sm" style="color: var(--muted);">{{ $product->vendor?->bio }}</p>
                </div>

                <form action="{{ route('cart.add') }}" method="POST" class="mt-8 flex flex-col gap-4 sm:flex-row">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="flex h-12 w-36 items-center rounded-full border bg-white" style="border-color: var(--line);">
                        <button type="button" class="px-4 text-lg font-black" style="color: var(--muted);" onclick="document.getElementById('quantity').value = Math.max(1, parseInt(document.getElementById('quantity').value) - 1)">-</button>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-full border-0 bg-transparent text-center font-black focus:ring-0" style="color: var(--ink);">
                        <button type="button" class="px-4 text-lg font-black" style="color: var(--muted);" onclick="document.getElementById('quantity').value = Math.min({{ $product->stock }}, parseInt(document.getElementById('quantity').value) + 1)">+</button>
                    </div>
                    <button type="submit" class="pill-button flex-1">{{ __('messages.add_to_cart') }}</button>
                </form>
            </div>
        </div>

        @if($product->reviews->count())
            <section class="mt-12">
                <h2 class="text-2xl font-black" style="color: var(--ink);">{{ __('messages.reviews') }}</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    @foreach($product->reviews as $review)
                        <div class="theme-panel rounded-lg p-5">
                            <p class="font-black" style="color: var(--brand);">★ {{ $review->rating }}</p>
                            <p class="mt-2" style="color: var(--muted);">{{ $review->comment }}</p>
                            <p class="mt-3 text-sm font-bold" style="color: #aa9179;">{{ $review->user->name }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if($relatedProducts->count() > 0)
            <section class="mt-16">
                <h2 class="text-3xl font-black" style="color: var(--ink);">{{ __('messages.related_products') }}</h2>
                <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($relatedProducts as $related)
                        <x-store-product-card :product="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </section>
</x-app-layout>
