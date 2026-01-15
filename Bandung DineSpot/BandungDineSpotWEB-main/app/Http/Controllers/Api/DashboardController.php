<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\Reservasi;
use App\Models\Ulasan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function userDashboard(Request $request)
    {
        $user = $request->user();

        $reservasis = Reservasi::with(['restaurant', 'pembayaran', 'rescheduleRequests'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $stats = [
            'total_reservasi' => $reservasis->count(),
            'pending' => $reservasis->where('status', 'pending')->count(),
            'diterima' => $reservasis->where('status', 'diterima')->count(),
            'ditolak' => $reservasis->where('status', 'ditolak')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'stats' => $stats,
                'reservasis' => $reservasis
            ]
        ]);
    }

    public function restoranDashboard(Request $request)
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
                'success' => true,
                'data' => [
                    'restaurant' => null,
                    'stats' => [
                        'total_reservasi' => 0,
                        'pending' => 0,
                        'datang' => 0,
                        'tidak_datang' => 0,
                        'total_uang_masuk' => 0,
                        'total_ulasan' => 0,
                    ]
                ]
            ]);
        }

        $totalReservasi = Reservasi::where('restaurant_id', $restaurant->id)->count();
        $pending = Reservasi::where('restaurant_id', $restaurant->id)->where('status', 'pending')->count();
        $datang = Reservasi::where('restaurant_id', $restaurant->id)->where('status_kedatangan', 'datang')->count();
        $tidakDatang = Reservasi::where('restaurant_id', $restaurant->id)->where('status_kedatangan', 'tidak_datang')->count();

        $totalUangMasuk = Pembayaran::whereHas('reservasi', function ($q) use ($restaurant) {
            $q->where('restaurant_id', $restaurant->id);
        })->where('status', 'paid')->sum('jumlah');

        $totalUlasan = Ulasan::where('restaurant_id', $restaurant->id)->count();
        $ratingRataRata = Ulasan::where('restaurant_id', $restaurant->id)->avg('rating');

        return response()->json([
            'success' => true,
            'data' => [
                'restaurant' => $restaurant,
                'stats' => [
                    'total_reservasi' => $totalReservasi,
                    'pending' => $pending,
                    'datang' => $datang,
                    'tidak_datang' => $tidakDatang,
                    'total_uang_masuk' => $totalUangMasuk,
                    'total_ulasan' => $totalUlasan,
                    'rating_rata_rata' => round($ratingRataRata, 1),
                ]
            ]
        ]);
    }

    public function adminDashboard(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'total_users' => User::where('role', 'user')->count(),
                'total_restaurants' => Restaurant::count(),
                'pending_restaurants' => Restaurant::where('is_verified', false)->count(),
                'verified_restaurants' => Restaurant::where('is_verified', true)->count(),
                'total_reservasi' => Reservasi::count(),
                'total_ulasan' => Ulasan::count(),
            ]
        ]);
    }

    public function adminRestaurants(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $restaurants = Restaurant::with('user')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $restaurants
        ]);
    }

    public function verifyRestaurant(Restaurant $restaurant, Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $restaurant->update(['is_verified' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil diverifikasi',
            'data' => $restaurant
        ]);
    }

    public function destroyRestaurant(Restaurant $restaurant, Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $restaurant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil dihapus'
        ]);
    }

    public function laporanKeuangan(Request $request)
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

        $pembayarans = Pembayaran::with(['reservasi.user'])
            ->whereHas('reservasi', function ($q) use ($restaurant) {
                $q->where('restaurant_id', $restaurant->id);
            })
            ->where('status', 'paid')
            ->orderBy('paid_at', 'desc')
            ->get();

        $totalUangMasuk = $pembayarans->sum('jumlah');

        return response()->json([
            'success' => true,
            'data' => [
                'pembayarans' => $pembayarans,
                'total_uang_masuk' => $totalUangMasuk
            ]
        ]);
    }
}
