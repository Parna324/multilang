<x-app-layout>
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">{{ __('messages.customer_dashboard_label') }}</p>
            <h1 class="mt-2 text-4xl font-black" style="color: var(--ink);">{{ __('messages.customer_dashboard_title') }}</h1>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="theme-panel rounded-lg p-6">
                <p class="text-sm font-bold uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.orders') }}</p>
                <p class="mt-3 text-4xl font-black" style="color: var(--ink);">{{ $stats['orders_count'] }}</p>
            </div>
            <div class="theme-panel rounded-lg p-6">
                <p class="text-sm font-bold uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.pending') }}</p>
                <p class="mt-3 text-4xl font-black" style="color: var(--ink);">{{ $stats['pending_orders'] }}</p>
            </div>
            <div class="theme-panel rounded-lg p-6">
                <p class="text-sm font-bold uppercase tracking-widest" style="color: #aa9179;">{{ __('messages.total_spent') }}</p>
                <p class="mt-3 text-4xl font-black" style="color: var(--ink);">₹{{ number_format($stats['total_spent'], 2) }}</p>
            </div>
        </div>

        <div class="theme-panel mt-10 rounded-lg p-6">
            <h2 class="text-2xl font-black" style="color: var(--ink);">{{ __('messages.recent_orders') }}</h2>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr style="color: #aa9179;">
                            <th class="pb-3">{{ __('messages.order') }}</th>
                            <th class="pb-3">{{ __('messages.items') }}</th>
                            <th class="pb-3">{{ __('messages.status') }}</th>
                            <th class="pb-3">{{ __('messages.amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr style="border-top: 1px solid var(--line); color: var(--muted);">
                                <td class="py-4 font-black" style="color: var(--ink);">#{{ $order->id }}</td>
                                <td class="py-4">{{ $order->items->count() }}</td>
                                <td class="py-4">{{ ucfirst($order->status) }}</td>
                                <td class="py-4">₹{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6" style="color: var(--muted);">{{ __('messages.no_orders_yet') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</x-app-layout>
