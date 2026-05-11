<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items.product.translations')->latest();

        if (!$request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        return response()->json($query->paginate(12));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'payment_method' => ['required', Rule::in(['cod', 'razorpay', 'stripe'])],
            'payment_reference' => ['nullable', 'string', 'max:255'],
            'shipping_address' => ['required', 'array'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $order = DB::transaction(function () use ($request, $data) {
            $products = Product::approved()->whereIn('id', collect($data['items'])->pluck('product_id'))->lockForUpdate()->get()->keyBy('id');
            $total = 0;

            foreach ($data['items'] as $item) {
                $product = $products[$item['product_id']] ?? null;
                abort_if(!$product || $product->stock < $item['quantity'], 422, 'Product is unavailable or out of stock.');
                $total += $product->price * $item['quantity'];
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'total_amount' => $total,
                'payment_method' => $data['payment_method'],
                'payment_status' => $data['payment_method'] === 'cod' ? 'pending' : 'paid',
                'status' => 'placed',
                'shipping_address' => $data['shipping_address'],
            ]);

            foreach ($data['items'] as $item) {
                $product = $products[$item['product_id']];
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);
                $product->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        return response()->json($order->load('items.product.translations'), 201);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($request->user()->isAdmin() || $order->user_id === $request->user()->id, 403);

        return response()->json($order->load('items.product.translations'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['placed', 'processing', 'shipped', 'delivered', 'cancelled'])],
        ]);

        $order->update($data);

        return response()->json($order);
    }
}
