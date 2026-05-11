<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class AdminVendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::with('user')->latest()->paginate(15);

        return view('admin.vendors.index', compact('vendors'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,suspended'],
        ]);

        $vendor->update($data);

        return redirect()->back()->with('success', 'Vendor status updated successfully.');
    }
}
