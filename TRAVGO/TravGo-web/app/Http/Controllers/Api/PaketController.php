<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index(Request $request)
    {
        $query = paket::with('kategori');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('hotel_nama', 'like', "%{$search}%");
        }

        if ($request->has('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $pakets = $query->paginate(10);

        return response()->json($pakets);
    }

    public function show($id)
    {
        $paket = paket::with(['kategori', 'ulasans.user'])->find($id);

        if (!$paket) {
            return response()->json(['message' => 'Paket not found'], 404);
        }

        return response()->json($paket);
    }
}
