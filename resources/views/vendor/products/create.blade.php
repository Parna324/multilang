<x-app-layout>
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-sm font-black uppercase tracking-widest" style="color: var(--brand);">Vendor Products</p>
            <h1 class="mt-2 text-4xl font-black" style="color: var(--ink);">Post a New Product</h1>
        </div>

        <div class="theme-panel rounded-lg p-6 sm:p-8">
            <form action="{{ route('vendor.products.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-6">
                @csrf
                @include('vendor.products.partials.form', ['product' => null])
                <div class="flex justify-end">
                    <button type="submit" class="pill-button">Submit for Approval</button>
                </div>
            </form>
        </div>
    </section>
</x-app-layout>
