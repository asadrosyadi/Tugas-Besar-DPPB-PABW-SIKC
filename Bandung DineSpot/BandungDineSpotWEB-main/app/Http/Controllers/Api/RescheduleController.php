<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RescheduleRequest;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class RescheduleController extends Controller
{
    public function index(Request $request)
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

        $requests = RescheduleRequest::with(['reservasi.user'])
            ->whereHas('reservasi', function ($q) use ($restaurant) {
                $q->where('restaurant_id', $restaurant->id);
            })
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $requests
        ]);
    }

    public function store(Request $request, Reservasi $reservasi)
    {
        $user = $request->user();

        if ($reservasi->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if (!$reservasi->pembayaran || $reservasi->pembayaran->status !== 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi harus dibayar sebelum mengajukan perubahan jadwal'
            ], 400);
        }

        if ($reservasi->status_kedatangan === 'datang') {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi yang sudah datang tidak dapat diubah jadwalnya'
            ], 400);
        }

        $pending = RescheduleRequest::where('reservasi_id', $reservasi->id)
            ->where('status', 'pending')
            ->exists();

        if ($pending) {
            return response()->json([
                'success' => false,
                'message' => 'Masih ada permintaan perubahan jadwal yang menunggu konfirmasi'
            ], 400);
        }

        $request->validate([
            'jadwal_baru' => 'required|date|after:now',
            'alasan' => 'required|string|max:500',
        ]);

        $reschedule = RescheduleRequest::create([
            'reservasi_id' => $reservasi->id,
            'jadwal_lama' => $reservasi->waktu_reservasi,
            'jadwal_baru' => $request->jadwal_baru,
            'alasan' => $request->alasan,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan perubahan jadwal berhasil dikirim',
            'data' => $reschedule
        ], 201);
    }

    public function approve(RescheduleRequest $reschedule, Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'restoran') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($reschedule->reservasi->restaurant_id !== $user->restaurant?->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($reschedule->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Permintaan ini sudah diproses'
            ], 400);
        }

        $reschedule->reservasi->update([
            'waktu_reservasi' => $reschedule->jadwal_baru,
        ]);

        $reschedule->update([
            'status' => 'approved',
            'ditanggapi_pada' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Perubahan jadwal berhasil disetujui',
            'data' => $reschedule->load('reservasi')
        ]);
    }

    public function reject(RescheduleRequest $reschedule, Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'restoran') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($reschedule->reservasi->restaurant_id !== $user->restaurant?->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($reschedule->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Permintaan ini sudah diproses'
            ], 400);
        }

        $reschedule->update([
            'status' => 'rejected',
            'ditanggapi_pada' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan perubahan jadwal ditolak',
            'data' => $reschedule
        ]);
    }
}
