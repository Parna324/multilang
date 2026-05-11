<x-app-layout>
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">Vendor Products</p>
                <h1 class="mt-2 text-4xl font-black" style="color: var(--ink);">Manage Your Listings</h1>
            </div>
            <a href="{{ route('vendor.products.create') }}" class="pill-button">Add Product</a>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-lg border px-4 py-3" style="border-color: #d5bf9e; background: #fff6ec; color: #7c5a3e;">{{ session('success') }}</div>
        @endif

        <div class="theme-panel rounded-lg p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr style="color: #aa9179;">
                            <th class="pb-3">Product</th>
                            <th class="pb-3">Category</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3">Price</th>
                            <th class="pb-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr style="border-top: 1px solid var(--line);">
                                <td class="py-4 font-black" style="color: var(--ink);">{{ $product->name }}</td>
                                <td class="py-4" style="color: var(--muted);">{{ $product->category->name }}</td>
                                <td class="py-4" style="color: var(--muted);">{{ ucfirst($product->status) }}</td>
                                <td class="py-4" style="color: var(--muted);">₹{{ number_format($product->price, 2) }}</td>
                                <td class="py-4">
                                    <div class="flex gap-3">
                                        <a href="{{ route('vendor.products.edit', $product) }}" style="color: var(--brand-strong);" class="font-bold">Edit</a>
                                        <form action="{{ route('vendor.products.destroy', $product) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="color: #9a4f36;" class="font-bold">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $products->links() }}
            </div>
        </div>
    </section>
</x-app-layout>
