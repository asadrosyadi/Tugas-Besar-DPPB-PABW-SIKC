<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'user') {
            $reservasis = Reservasi::with(['restaurant', 'pembayaran', 'rescheduleRequests'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        } elseif ($user->role === 'restoran') {
            $restaurant = $user->restaurant;
            if (!$restaurant) {
                return response()->json([
                    'success' => false,
                    'message' => 'Restaurant tidak ditemukan'
                ], 404);
            }
            $reservasis = Reservasi::with(['user', 'pembayaran'])
                ->where('restaurant_id', $restaurant->id)
                ->latest()
                ->get();
        } else {
            $reservasis = Reservasi::with(['user', 'restaurant', 'pembayaran'])
                ->latest()
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $reservasis
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'waktu_reservasi' => 'required|date|after:now',
            'jumlah_tamu' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:255',
        ]);

        $restaurant = Restaurant::find($request->restaurant_id);
        if (!$restaurant->is_verified) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurant belum terverifikasi'
            ], 400);
        }

        $reservasi = Reservasi::create([
            'user_id' => $request->user()->id,
            'restaurant_id' => $request->restaurant_id,
            'waktu_reservasi' => $request->waktu_reservasi,
            'jumlah_tamu' => $request->jumlah_tamu,
            'catatan' => $request->catatan,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil dibuat',
            'data' => $reservasi->load('restaurant')
        ], 201);
    }

    public function show(Reservasi $reservasi, Request $request)
    {
        $user = $request->user();

        if ($user->role === 'user' && $reservasi->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($user->role === 'restoran' && $reservasi->restaurant_id !== $user->restaurant?->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $reservasi->load(['user', 'restaurant', 'pembayaran', 'rescheduleRequests', 'ulasan']);

        return response()->json([
            'success' => true,
            'data' => $reservasi
        ]);
    }

    public function approve(Reservasi $reservasi, Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'restoran' || $reservasi->restaurant_id !== $user->restaurant?->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $reservasi->update(['status' => 'diterima']);

        return response()->json([
            'success' => true,
            'message' => 'Reservasi diterima',
            'data' => $reservasi
        ]);
    }

    public function reject(Reservasi $reservasi, Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'restoran' || $reservasi->restaurant_id !== $user->restaurant?->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $reservasi->update(['status' => 'ditolak']);

        return response()->json([
            'success' => true,
            'message' => 'Reservasi ditolak',
            'data' => $reservasi
        ]);
    }

    public function markDatang(Reservasi $reservasi, Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'restoran' || $reservasi->restaurant_id !== $user->restaurant?->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $reservasi->update(['status_kedatangan' => 'datang']);

        return response()->json([
            'success' => true,
            'message' => 'Status kedatangan diperbarui',
            'data' => $reservasi
        ]);
    }

    public function markTidakDatang(Reservasi $reservasi, Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'restoran' || $reservasi->restaurant_id !== $user->restaurant?->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $reservasi->update(['status_kedatangan' => 'tidak_datang']);

        return response()->json([
            'success' => true,
            'message' => 'Tamu ditandai tidak datang',
            'data' => $reservasi
        ]);
    }
}
