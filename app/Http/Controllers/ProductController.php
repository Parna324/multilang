<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'vendor', 'translations', 'reviews'])->approved();

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('q')) {
            $locale = $request->query('language', app()->getLocale());
            $query->whereHas('translations', function ($translation) use ($request, $locale) {
                $translation->where('locale', $locale)
                    ->where(function ($inner) use ($request) {
                        $inner->where('name', 'like', '%'.$request->q.'%')
                            ->orWhere('description', 'like', '%'.$request->q.'%');
                    });
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('region')) {
            $query->where(function ($inner) use ($request) {
                $inner->where('region', $request->region)
                    ->orWhereHas('vendor', fn ($vendor) => $vendor->where('region', $request->region));
            });
        }

        $products = $query->latest()->paginate(12);
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        abort_unless($product->status === 'approved', 404);

        $product->increment('views_count');
        $product->load('category', 'vendor', 'translations', 'reviews.user');
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->approved()
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
