<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $vendors = Vendor::with('user:id,name,email')
            ->withCount('products')
            ->when($request->query('region'), fn ($query, $region) => $query->where('region', $region))
            ->where('status', 'approved')
            ->paginate(12);

        return response()->json($vendors);
    }

    public function show(Vendor $vendor)
    {
        return response()->json($vendor->load(['user:id,name,email', 'products.translations', 'products.category']));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:120'],
            'location_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'location_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'bio' => ['nullable', 'string', 'max:2000'],
        ]);

        $vendor = $request->user()->vendor;
        abort_unless($vendor, 403);
        $vendor->update($data);

        return response()->json($vendor);
    }

    public function approve(Vendor $vendor)
    {
        $vendor->update(['status' => 'approved']);

        return response()->json($vendor);
    }
}
