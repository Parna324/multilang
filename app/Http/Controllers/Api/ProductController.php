<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'language' => ['nullable', Rule::in(['en', 'hi', 'pa'])],
            'category' => ['nullable', 'string', 'max:120'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'gte:min_price'],
            'region' => ['nullable', 'string', 'max:120'],
            'nearby' => ['nullable', 'boolean'],
        ]);

        $locale = $data['language'] ?? app()->getLocale();
        $query = Product::query()
            ->with(['category', 'vendor', 'translations', 'reviews'])
            ->approved();

        $query->when($data['category'] ?? null, fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)));
        $query->when($data['min_price'] ?? null, fn ($q, $price) => $q->where('price', '>=', $price));
        $query->when($data['max_price'] ?? null, fn ($q, $price) => $q->where('price', '<=', $price));
        $query->when($data['region'] ?? null, fn ($q, $region) => $q->where(function ($inner) use ($region) {
            $inner->where('region', $region)->orWhereHas('vendor', fn ($v) => $v->where('region', $region));
        }));
        $query->when($data['q'] ?? null, function ($q, $term) use ($locale) {
            $q->whereHas('translations', function ($translation) use ($term, $locale) {
                $translation->where('locale', $locale)
                    ->where(fn ($inner) => $inner
                        ->where('name', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%"));
            });
        });

        $products = $query->latest()->paginate(12)->through(fn ($product) => $this->productPayload($product, $locale));

        return response()->json($products);
    }

    public function show(Request $request, Product $product)
    {
        abort_unless($product->status === 'approved' || $request->user()?->isAdmin(), 404);

        $product->increment('views_count');
        $product->load(['category', 'vendor.user', 'translations', 'reviews.user']);

        return response()->json([
            'product' => $this->productPayload($product, $request->query('language', app()->getLocale())),
            'recommendations' => $this->recommendations($product),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isVendor() && $user->vendor, 403);

        $data = $this->validatedProduct($request);
        $baseTranslation = $data['translations']['en'] ?? collect($data['translations'])->first();
        $baseName = $baseTranslation['name'] ?? 'Product';
        $baseDescription = $baseTranslation['description'] ?? $baseName;

        $product = Product::create([
            'category_id' => $data['category_id'],
            'vendor_id' => $user->vendor->id,
            'slug' => Str::slug($baseName).'-'.Str::lower(Str::random(6)),
            'name' => $baseName,
            'description' => $baseDescription,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image' => $data['image'] ?? null,
            'region' => $data['region'] ?? $user->vendor->region,
            'status' => 'pending',
            'metadata' => ['seo_keywords' => $data['seo_keywords'] ?? []],
        ]);

        $this->syncTranslations($product, $data['translations']);

        return response()->json($product->load('translations'), 201);
    }

    public function update(Request $request, Product $product)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || ($user->isVendor() && $product->vendor_id === $user->vendor?->id), 403);

        $data = $this->validatedProduct($request, true);
        $productData = collect($data)->only(['category_id', 'price', 'stock', 'image', 'region'])->toArray();

        if (isset($data['translations'])) {
            $baseTranslation = $data['translations']['en'] ?? collect($data['translations'])->first();
            $productData['name'] = $baseTranslation['name'] ?? $product->name;
            $productData['description'] = $baseTranslation['description'] ?? $product->description;
        }

        $product->update($productData);

        if (isset($data['translations'])) {
            $this->syncTranslations($product, $data['translations']);
        }

        return response()->json($product->load('translations'));
    }

    public function destroy(Request $request, Product $product)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || ($user->isVendor() && $product->vendor_id === $user->vendor?->id), 403);

        $product->delete();

        return response()->json(status: 204);
    }

    public function approve(Product $product)
    {
        $product->update(['status' => 'approved']);

        return response()->json($product);
    }

    public function categories()
    {
        return response()->json(Category::orderBy('name')->get());
    }

    private function validatedProduct(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'category_id' => [$required, 'exists:categories,id'],
            'price' => [$required, 'numeric', 'min:0'],
            'stock' => [$required, 'integer', 'min:0'],
            'image' => ['nullable', 'string', 'max:2048'],
            'region' => ['nullable', 'string', 'max:120'],
            'seo_keywords' => ['nullable', 'array'],
            'translations' => [$required, 'array'],
            'translations.en.name' => ['required_with:translations', 'string', 'max:255'],
            'translations.en.description' => ['nullable', 'string'],
            'translations.hi.name' => ['nullable', 'string', 'max:255'],
            'translations.hi.description' => ['nullable', 'string'],
            'translations.pa.name' => ['nullable', 'string', 'max:255'],
            'translations.pa.description' => ['nullable', 'string'],
        ]);
    }

    private function syncTranslations(Product $product, array $translations): void
    {
        foreach ($translations as $locale => $translation) {
            if (!filled($translation['name'] ?? null)) {
                continue;
            }

            ProductTranslation::updateOrCreate(
                ['product_id' => $product->id, 'locale' => $locale],
                [
                    'name' => $translation['name'],
                    'description' => $translation['description'] ?? $this->autoTranslateFallback($translation['name'], $locale),
                ]
            );
        }
    }

    private function autoTranslateFallback(string $text, string $locale): string
    {
        return "[{$locale} fallback] {$text}";
    }

    private function productPayload(Product $product, string $locale): array
    {
        $translation = $product->translateOrDefault($locale);

        return [
            'id' => $product->id,
            'slug' => $product->slug,
            'name' => $translation?->name,
            'description' => $translation?->description,
            'locale' => $translation?->locale,
            'price' => $product->price,
            'stock' => $product->stock,
            'image' => $product->image,
            'status' => $product->status,
            'region' => $product->region ?? $product->vendor?->region,
            'category' => $product->category,
            'vendor' => $product->vendor,
            'rating' => $product->averageRating(),
        ];
    }

    private function recommendations(Product $product)
    {
        return Product::query()
            ->with(['category', 'vendor', 'translations', 'reviews'])
            ->approved()
            ->whereKeyNot($product->id)
            ->where(function ($query) use ($product) {
                $query->where('category_id', $product->category_id)
                    ->orWhere('region', $product->region)
                    ->orWhereHas('vendor', fn ($vendor) => $vendor->where('region', $product->vendor?->region));
            })
            ->orderByDesc('views_count')
            ->limit(6)
            ->get()
            ->map(fn ($recommended) => $this->productPayload($recommended, app()->getLocale()));
    }
}
