<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register'])->name('auth.register');
        Route::post('login', [AuthController::class, 'login'])->name('auth.login');
        Route::middleware('api_token')->group(function () {
            Route::get('me', [AuthController::class, 'me'])->name('auth.me');
            Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');
        });
    });

    Route::get('products/categories', [ProductController::class, 'categories'])->name('products.categories');
    Route::apiResource('products', ProductController::class)->only(['index', 'show']);
    Route::get('products/{product}/reviews', [ReviewController::class, 'index'])->name('products.reviews.index');
    Route::get('vendors', [VendorController::class, 'index'])->name('vendors.index');
    Route::get('vendors/{vendor}', [VendorController::class, 'show'])->name('vendors.show');

    Route::middleware('api_token')->group(function () {
        Route::apiResource('orders', OrderController::class)->only(['index', 'store', 'show']);
        Route::post('products/{product}/reviews', [ReviewController::class, 'store'])->name('products.reviews.store');
        Route::get('wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
        Route::post('wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

        Route::middleware('role:vendor')->group(function () {
            Route::apiResource('products', ProductController::class)->only(['store', 'update', 'destroy']);
            Route::put('vendors/me', [VendorController::class, 'update'])->name('vendors.me.update');
        });

        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::get('analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
            Route::post('products/{product}/approve', [ProductController::class, 'approve'])->name('admin.products.approve');
            Route::post('vendors/{vendor}/approve', [VendorController::class, 'approve'])->name('admin.vendors.approve');
            Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.status');
        });
    });
});
