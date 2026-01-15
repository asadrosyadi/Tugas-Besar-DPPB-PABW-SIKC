<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UlasanController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pemesanan_id' => 'required|exists:pemesanans,id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $pemesanan = Pemesanan::where('user_id', $request->user()->id)
            ->where('id', $request->pemesanan_id)
            ->first();

        if (!$pemesanan) {
            return response()->json(['message' => 'Pemesanan not found or unauthorized'], 404);
        }

        if ($pemesanan->status !== 'selesai') {
            return response()->json(['message' => 'Cannot review a booking that is not completed'], 400);
        }

        if ($pemesanan->ulasan) {
            return response()->json(['message' => 'You have already reviewed this booking'], 400);
        }

        $ulasan = Ulasan::create([
            'user_id' => $request->user()->id,
            'paket_id' => $pemesanan->paket_id,
            'pemesanan_id' => $pemesanan->id,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return response()->json([
            'message' => 'Review submitted successfully',
            'ulasan' => $ulasan
        ], 201);
    }
}
