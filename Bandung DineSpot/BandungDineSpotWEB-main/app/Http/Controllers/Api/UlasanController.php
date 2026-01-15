<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use App\Models\UlasanBalasan;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index(Request $request, Restaurant $restaurant)
    {
        $ulasans = Ulasan::with(['user', 'balasan'])
            ->where('restaurant_id', $restaurant->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $ulasans
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
        ]);

        $ulasan = Ulasan::create([
            'user_id' => $request->user()->id,
            'restaurant_id' => $request->restaurant_id,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil dikirim',
            'data' => $ulasan->load('user')
        ], 201);
    }

    public function myRestaurantUlasans(Request $request)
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

        $ulasans = Ulasan::with(['user', 'balasan'])
            ->where('restaurant_id', $restaurant->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $ulasans
        ]);
    }

    public function balas(Request $request, Ulasan $ulasan)
    {
        $user = $request->user();

        if ($user->role !== 'restoran') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($ulasan->restaurant_id !== $user->restaurant?->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($ulasan->balasan) {
            return response()->json([
                'success' => false,
                'message' => 'Ulasan ini sudah dibalas'
            ], 400);
        }

        $request->validate([
            'balasan' => 'required|string|max:1000',
        ]);

        $balasan = UlasanBalasan::create([
            'ulasan_id' => $ulasan->id,
            'restaurant_id' => $user->restaurant->id,
            'balasan' => $request->balasan,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Balasan berhasil dikirim',
            'data' => $balasan
        ], 201);
    }

    public function destroy(Ulasan $ulasan, Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $ulasan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil dihapus'
        ]);
    }
}
