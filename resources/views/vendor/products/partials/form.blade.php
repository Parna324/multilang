@php
    $translations = $product?->translations?->keyBy('locale') ?? collect();
@endphp

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-bold" style="color: var(--ink);">Category</label>
        <select name="category_id" class="w-full rounded-md border px-3 py-3" style="border-color: var(--line); background: rgba(255,252,248,.9); color: var(--ink);">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-2 block text-sm font-bold" style="color: var(--ink);">Region</label>
        <input type="text" name="region" value="{{ old('region', $product?->region) }}" class="w-full rounded-md border px-3 py-3" style="border-color: var(--line); background: rgba(255,252,248,.9); color: var(--ink);">
    </div>
    <div>
        <label class="mb-2 block text-sm font-bold" style="color: var(--ink);">Price</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $product?->price) }}" class="w-full rounded-md border px-3 py-3" style="border-color: var(--line); background: rgba(255,252,248,.9); color: var(--ink);">
    </div>
    <div>
        <label class="mb-2 block text-sm font-bold" style="color: var(--ink);">Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $product?->stock) }}" class="w-full rounded-md border px-3 py-3" style="border-color: var(--line); background: rgba(255,252,248,.9); color: var(--ink);">
    </div>
</div>

<div>
    <label class="mb-2 block text-sm font-bold" style="color: var(--ink);">Product Image</label>
    <input type="file" name="image" class="w-full rounded-md border px-3 py-3" style="border-color: var(--line); background: rgba(255,252,248,.9); color: var(--ink);">
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <div class="rounded-lg border p-4" style="border-color: var(--line); background: rgba(255,252,248,.65);">
        <h3 class="mb-4 text-xl font-black" style="color: var(--ink);">English</h3>
        <div class="grid gap-4">
            <input type="text" name="name_en" value="{{ old('name_en', $translations->get('en')?->name) }}" placeholder="Product name" class="rounded-md border px-3 py-3" style="border-color: var(--line); background: rgba(255,252,248,.95); color: var(--ink);">
            <textarea name="description_en" rows="5" placeholder="Description" class="rounded-md border px-3 py-3" style="border-color: var(--line); background: rgba(255,252,248,.95); color: var(--ink);">{{ old('description_en', $translations->get('en')?->description) }}</textarea>
        </div>
    </div>
    <div class="rounded-lg border p-4" style="border-color: var(--line); background: rgba(255,252,248,.65);">
        <h3 class="mb-4 text-xl font-black" style="color: var(--ink);">Hindi</h3>
        <div class="grid gap-4">
            <input type="text" name="name_hi" value="{{ old('name_hi', $translations->get('hi')?->name) }}" placeholder="Product name" class="rounded-md border px-3 py-3" style="border-color: var(--line); background: rgba(255,252,248,.95); color: var(--ink);">
            <textarea name="description_hi" rows="5" placeholder="Description" class="rounded-md border px-3 py-3" style="border-color: var(--line); background: rgba(255,252,248,.95); color: var(--ink);">{{ old('description_hi', $translations->get('hi')?->description) }}</textarea>
        </div>
    </div>
    <div class="rounded-lg border p-4" style="border-color: var(--line); background: rgba(255,252,248,.65);">
        <h3 class="mb-4 text-xl font-black" style="color: var(--ink);">Punjabi</h3>
        <div class="grid gap-4">
            <input type="text" name="name_pa" value="{{ old('name_pa', $translations->get('pa')?->name) }}" placeholder="Product name" class="rounded-md border px-3 py-3" style="border-color: var(--line); background: rgba(255,252,248,.95); color: var(--ink);">
            <textarea name="description_pa" rows="5" placeholder="Description" class="rounded-md border px-3 py-3" style="border-color: var(--line); background: rgba(255,252,248,.95); color: var(--ink);">{{ old('description_pa', $translations->get('pa')?->description) }}</textarea>
        </div>
    </div>
</div>
