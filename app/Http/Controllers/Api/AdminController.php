<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;

class AdminController extends Controller
{
    public function analytics()
    {
        return response()->json([
            'sales_total' => Order::whereIn('payment_status', ['paid', 'pending'])->sum('total_amount'),
            'orders_count' => Order::count(),
            'users_count' => User::count(),
            'pending_products' => Product::where('status', 'pending')->count(),
            'pending_vendors' => Vendor::where('status', 'pending')->count(),
            'top_products' => Product::with('translations')
                ->withCount('reviews')
                ->orderByDesc('views_count')
                ->limit(10)
                ->get(),
        ]);
    }
}
