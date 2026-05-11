<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return response()->json($request->user()->wishlistProducts()->with('translations', 'category')->paginate(12));
    }

    public function toggle(Request $request, Product $product)
    {
        $attached = $request->user()->wishlistProducts()->whereKey($product->id)->exists();

        $attached
            ? $request->user()->wishlistProducts()->detach($product->id)
            : $request->user()->wishlistProducts()->attach($product->id);

        return response()->json(['wishlisted' => !$attached]);
    }
}
