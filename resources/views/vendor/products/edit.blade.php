<x-app-layout>
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">Vendor Products</p>
            <h1 class="mt-2 text-4xl font-black" style="color: var(--ink);">Edit Product</h1>
        </div>

        <div class="theme-panel rounded-lg p-6 sm:p-8">
            <form action="{{ route('vendor.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="grid gap-6">
                @csrf
                @method('PUT')
                @include('vendor.products.partials.form', ['product' => $product])
                <div class="flex justify-end">
                    <button type="submit" class="pill-button">Update Product</button>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>
