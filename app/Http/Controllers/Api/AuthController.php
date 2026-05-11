<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['nullable', Rule::in(['customer', 'vendor'])],
            'store_name' => ['required_if:role,vendor', 'nullable', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:120'],
            'location_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'location_lng' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $role = Role::firstOrCreate(['name' => $data['role'] ?? 'customer']);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => $role->id,
        ]);

        if ($role->name === 'vendor') {
            Vendor::create([
                'user_id' => $user->id,
                'store_name' => $data['store_name'],
                'region' => $data['region'] ?? null,
                'location_lat' => $data['location_lat'] ?? null,
                'location_lng' => $data['location_lng'] ?? null,
            ]);
        }

        return response()->json([
            'token' => $user->createApiToken('storefront'),
            'user' => $user->load('role', 'vendor'),
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::with('role', 'vendor')->where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials.'], 422);
        }

        return response()->json([
            'token' => $user->createApiToken('storefront'),
            'user' => $user,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user()->load('role', 'vendor'));
    }

    public function logout(Request $request)
    {
        $plainToken = $request->bearerToken();
        $request->user()->apiTokens()->where('token', hash('sha256', $plainToken))->delete();

        return response()->json(['message' => 'Logged out.']);
    }
}
