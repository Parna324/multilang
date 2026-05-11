<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductTranslation;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'region' => 'nullable|string|max:120',
            'status' => 'nullable|in:pending,approved'
        ]);

        $data = $request->only(['category_id', 'price', 'stock', 'region', 'status']);
        $data['slug'] = Str::slug($request->name).'-'.Str::lower(Str::random(5));
        $data['status'] = $request->input('status', 'approved');
        $data['name'] = $request->name;
        $data['description'] = $request->description;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product = Product::create($data);
        ProductTranslation::create([
            'product_id' => $product->id,
            'locale' => 'en',
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'region' => 'nullable|string|max:120',
            'status' => 'nullable|in:pending,approved'
        ]);

        $data = $request->only(['category_id', 'price', 'stock', 'region', 'status']);
        $data['name'] = $request->name;
        $data['description'] = $request->description;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product->update($data);
        ProductTranslation::updateOrCreate(
            ['product_id' => $product->id, 'locale' => 'en'],
            ['name' => $request->name, 'description' => $request->description]
        );

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }

    public function approve(Product $product)
    {
        $product->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'Product approved successfully');
    }
}
