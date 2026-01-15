<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index(Request $request)
    {
        $query = Restaurant::query()
            ->where('is_verified', true);

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $restaurants = $query->latest()->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'data' => $restaurants
        ]);
    }

    public function show(Restaurant $restaurant)
    {
        if (!$restaurant->is_verified) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurant tidak ditemukan'
            ], 404);
        }

        $restaurant->load(['ulasans.user', 'ulasans.balasan']);

        $ratingRataRata = $restaurant->ulasans()->avg('rating');

        return response()->json([
            'success' => true,
            'data' => [
                'restaurant' => $restaurant,
                'rating_rata_rata' => round($ratingRataRata, 1)
            ]
        ]);
    }

    public function myRestaurant(Request $request)
    {
        $user = $request->user();
        
        if ($user->role !== 'restoran') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $restaurant = $user->restaurant;

        if (!$restaurant) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurant tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $restaurant
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'restoran') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $restaurant = $user->restaurant;

        if (!$restaurant) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurant tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'address', 'phone', 'deskripsi');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('restaurants', 'public');
        }

        $restaurant->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Profil restoran berhasil diperbarui',
            'data' => $restaurant
        ]);
    }
}
