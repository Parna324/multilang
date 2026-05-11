<x-app-layout>
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8 grid gap-6 lg:grid-cols-[1.2fr_.8fr]">
            <div>
                <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">{{ __('messages.vendor_hub_label') }}</p>
                <h1 class="mt-2 text-4xl font-black" style="color: var(--ink);">{{ $vendor->store_name }}</h1>
                <p class="mt-3 text-sm" style="color: var(--muted);">{{ $vendor->bio ?: __('messages.vendor_bio_fallback') }}</p>
            </div>
            <div class="theme-panel rounded-xl p-5">
                <p class="text-xs font-black uppercase tracking-[0.25em]" style="color: #aa9179;">{{ __('messages.vendor_quick_actions') }}</p>
                <div class="mt-4 grid gap-3">
                    <a href="{{ route('vendor.products.create') }}" class="pill-button w-full">{{ __('messages.post_new_product') }}</a>
                    <a href="{{ route('vendor.products.index') }}" class="rounded-full border px-4 py-2 text-center text-sm font-bold transition" style="border-color: var(--line); color: var(--ink); background: rgba(255, 252, 248, 0.74);">
                        {{ __('messages.manage_products') }}
                    </a>
                    <a href="{{ route('profile.edit') }}" class="rounded-full border px-4 py-2 text-center text-sm font-bold transition" style="border-color: var(--line); color: var(--ink); background: rgba(255, 252, 248, 0.74);">
                        {{ __('messages.update_profile') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-4">
            <div class="theme-panel rounded-lg p-6">
                <p class="text-sm font-bold uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.products') }}</p>
                <p class="mt-3 text-4xl font-black" style="color: var(--ink);">{{ $stats['products_count'] }}</p>
            </div>
            <div class="theme-panel rounded-lg p-6">
                <p class="text-sm font-bold uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.pending_approval') }}</p>
                <p class="mt-3 text-4xl font-black" style="color: var(--ink);">{{ $stats['pending_products'] }}</p>
            </div>
            <div class="theme-panel rounded-lg p-6">
                <p class="text-sm font-bold uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.approved') }}</p>
                <p class="mt-3 text-4xl font-black" style="color: var(--ink);">{{ $stats['approved_products'] }}</p>
            </div>
            <div class="theme-panel rounded-lg p-6">
                <p class="text-sm font-bold uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.total_stock') }}</p>
                <p class="mt-3 text-4xl font-black" style="color: var(--ink);">{{ $stats['stock_total'] }}</p>
            </div>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-[1.2fr_.8fr]">
            <div class="theme-panel rounded-lg p-6">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-2xl font-black" style="color: var(--ink);">{{ __('messages.latest_products') }}</h2>
                    <a href="{{ route('vendor.products.index') }}" style="color: var(--brand-strong);" class="text-sm font-black">{{ __('messages.manage_all') }}</a>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    @forelse($latestProducts as $product)
                        <div class="rounded-lg border p-4" style="border-color: var(--line); background: rgba(255,252,248,.7);">
                            <p class="text-xs font-black uppercase tracking-widest" style="color: #aa9179;">{{ $product->status }}</p>
                            <h3 class="mt-2 text-xl font-black" style="color: var(--ink);">{{ $product->name }}</h3>
                            <p class="mt-2 text-sm" style="color: var(--muted);">{{ $product->category->name }} · ₹{{ number_format($product->price, 2) }}</p>
                            <a href="{{ route('vendor.products.edit', $product) }}" class="mt-3 inline-flex text-xs font-bold" style="color: var(--brand-strong);">
                                {{ __('messages.edit_product') }}
                            </a>
                        </div>
                    @empty
                        <p style="color: var(--muted);">{{ __('messages.no_products_yet') }}</p>
                    @endforelse
                </div>
            </div>

            <div class="theme-panel rounded-lg p-6">
                <h2 class="text-2xl font-black" style="color: var(--ink);">{{ __('messages.recent_sales') }}</h2>
                <div class="mt-5 space-y-4">
                    @forelse($recentSales as $sale)
                        <div class="rounded-lg border p-4" style="border-color: var(--line); background: rgba(255,252,248,.7);">
                            <p class="font-black" style="color: var(--ink);">{{ $sale->product->name }}</p>
                            <p class="mt-1 text-sm" style="color: var(--muted);">{{ $sale->order->user->name }} · {{ __('messages.qty_short') }} {{ $sale->quantity }}</p>
                        </div>
                    @empty
                        <p style="color: var(--muted);">{{ __('messages.no_sales_yet') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
