<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $vendor = $request->user()->vendor;
        $products = Product::with('category', 'translations')
            ->where('vendor_id', $vendor->id)
            ->latest()
            ->paginate(12);

        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('vendor.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $vendor = $request->user()->vendor;
        $baseName = $data['name_en'];

        $productData = [
            'category_id' => $data['category_id'],
            'vendor_id' => $vendor->id,
            'slug' => Str::slug($baseName).'-'.Str::lower(Str::random(6)),
            'name' => $data['name_en'],
            'description' => $data['description_en'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'region' => $data['region'] ?? $vendor->region,
            'status' => 'pending',
        ];

        if ($request->hasFile('image')) {
            $productData['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($productData);
        $this->syncTranslations($product, $data);

        return redirect()->route('vendor.products.index')->with('success', 'Product submitted for admin approval.');
    }

    public function edit(Request $request, Product $product)
    {
        abort_unless($product->vendor_id === $request->user()->vendor?->id, 403);

        $product->load('translations');
        $categories = Category::orderBy('name')->get();

        return view('vendor.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        abort_unless($product->vendor_id === $request->user()->vendor?->id, 403);

        $data = $this->validated($request);
        $productData = [
            'category_id' => $data['category_id'],
            'name' => $data['name_en'],
            'description' => $data['description_en'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'region' => $data['region'] ?? $request->user()->vendor?->region,
            'status' => 'pending',
        ];

        if ($request->hasFile('image')) {
            $productData['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($productData);
        $this->syncTranslations($product, $data);

        return redirect()->route('vendor.products.index')->with('success', 'Product updated and sent for re-approval.');
    }

    public function destroy(Request $request, Product $product)
    {
        abort_unless($product->vendor_id === $request->user()->vendor?->id, 403);

        $product->delete();

        return redirect()->route('vendor.products.index')->with('success', 'Product deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'region' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'max:3072'],
            'name_en' => ['required', 'string', 'max:255'],
            'description_en' => ['required', 'string'],
            'name_hi' => ['nullable', 'string', 'max:255'],
            'description_hi' => ['nullable', 'string'],
            'name_pa' => ['nullable', 'string', 'max:255'],
            'description_pa' => ['nullable', 'string'],
        ]);
    }

    private function syncTranslations(Product $product, array $data): void
    {
        $translations = [
            'en' => ['name' => $data['name_en'], 'description' => $data['description_en']],
            'hi' => ['name' => $data['name_hi'] ?? null, 'description' => $data['description_hi'] ?? null],
            'pa' => ['name' => $data['name_pa'] ?? null, 'description' => $data['description_pa'] ?? null],
        ];

        foreach ($translations as $locale => $translation) {
            if (!filled($translation['name'])) {
                continue;
            }

            ProductTranslation::updateOrCreate(
                ['product_id' => $product->id, 'locale' => $locale],
                [
                    'name' => $translation['name'],
                    'description' => $translation['description'] ?: $translation['name'],
                ]
            );
        }
    }
}
