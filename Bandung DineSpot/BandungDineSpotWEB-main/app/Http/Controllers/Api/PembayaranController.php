<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function store(Request $request, Reservasi $reservasi)
    {
        $user = $request->user();

        if ($reservasi->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($reservasi->pembayaran) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran sudah ada untuk reservasi ini'
            ], 400);
        }

        $request->validate([
            'nama_pengirim' => 'required|string|max:255',
            'bank_pengirim' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:1',
            'bukti' => 'nullable|image|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('bukti-pembayaran', 'public');
        }

        $pembayaran = Pembayaran::create([
            'reservasi_id' => $reservasi->id,
            'nama_pengirim' => $request->nama_pengirim,
            'bank_pengirim' => $request->bank_pengirim,
            'jumlah' => $request->jumlah,
            'bukti_pembayaran' => $path,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $reservasi->update(['payment_status' => 'paid']);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil',
            'data' => $pembayaran
        ], 201);
    }

    public function refund(Pembayaran $pembayaran, Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'restoran') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($pembayaran->reservasi->restaurant_id !== $user->restaurant?->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        if ($pembayaran->status !== 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran belum bisa direfund'
            ], 400);
        }

        $pembayaran->update(['status' => 'refunded']);

        return response()->json([
            'success' => true,
            'message' => 'Dana berhasil direfund',
            'data' => $pembayaran
        ]);
    }
}
