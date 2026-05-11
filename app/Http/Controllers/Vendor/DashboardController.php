<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $vendor = $request->user()->vendor;

        $stats = [
            'products_count' => Product::where('vendor_id', $vendor->id)->count(),
            'pending_products' => Product::where('vendor_id', $vendor->id)->where('status', 'pending')->count(),
            'approved_products' => Product::where('vendor_id', $vendor->id)->where('status', 'approved')->count(),
            'stock_total' => Product::where('vendor_id', $vendor->id)->sum('stock'),
        ];

        $latestProducts = Product::with('category', 'translations')
            ->where('vendor_id', $vendor->id)
            ->latest()
            ->take(6)
            ->get();

        $recentSales = OrderItem::with('order.user', 'product.translations')
            ->whereHas('product', fn ($query) => $query->where('vendor_id', $vendor->id))
            ->latest()
            ->take(8)
            ->get();

        return view('vendor.dashboard', compact('stats', 'latestProducts', 'recentSales', 'vendor'));
    }
}
