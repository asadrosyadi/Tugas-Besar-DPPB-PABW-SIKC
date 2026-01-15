<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\paket;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $pemesanans = Pemesanan::with('paket')
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($pemesanans);
    }

    public function show(Request $request, $id)
    {
        $pemesanan = Pemesanan::with(['paket', 'ulasan'])
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (!$pemesanan) {
            return response()->json(['message' => 'Pemesanan not found'], 404);
        }

        return response()->json($pemesanan);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'paket_id' => 'required|exists:pakets,id',
            'nama_pemesan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'tanggal_berangkat' => 'required|date|after:today',
            'jumlah_orang' => 'required|integer|min:1',
            'catatan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $paket = paket::find($request->paket_id);
        $total_harga = $paket->harga * $request->jumlah_orang;

        $pemesanan = Pemesanan::create([
            'user_id' => $request->user()->id,
            'paket_id' => $request->paket_id,
            'nama_pemesan' => $request->nama_pemesan,
            'no_hp' => $request->no_hp,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'jumlah_orang' => $request->jumlah_orang,
            'harga_satuan' => $paket->harga,
            'total_harga' => $total_harga,
            'status' => 'pending',
            'catatan' => $request->catatan,
        ]);

        return response()->json([
            'message' => 'Pemesanan created successfully',
            'pemesanan' => $pemesanan
        ], 201);
    }
}
