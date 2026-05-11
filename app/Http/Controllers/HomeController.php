<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['category', 'vendor', 'translations', 'reviews'])->approved()->latest()->take(12)->get();
        $nearbyProducts = Product::with(['category', 'vendor', 'translations'])
            ->approved()
            ->where('region', request('region', 'Punjab'))
            ->take(8)
            ->get();
        $categories = Category::with(['products' => function ($query) {
            $query->with(['category', 'vendor', 'translations', 'reviews'])
                ->approved()
                ->latest()
                ->take(4);
        }])
            ->withCount(['products' => fn ($query) => $query->approved()])
            ->orderByDesc('products_count')
            ->get()
            ->filter(fn ($category) => $category->products_count > 0)
            ->values();

        return view('welcome', compact('featuredProducts', 'nearbyProducts', 'categories'));
    }
}
