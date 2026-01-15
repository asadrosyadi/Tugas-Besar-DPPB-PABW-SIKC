<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Poli;

class PoliApiController extends Controller
{
    /**
     * API: ambil semua poli.
     */
    public function index()
    {
        return response()->json(['success' => true, 'data' => Poli::all()]);
    }

    /**
     * API: ambil detail satu poli.
     */
    public function show(Poli $poli)
    {
        return response()->json(['success' => true, 'data' => $poli]);
    }

    /**
     * API: buat poli baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $p = Poli::create($data);

        return response()->json(['success' => true, 'data' => $p], 201);
    }

    /**
     * API: perbarui data poli.
     */
    public function update(Request $request, Poli $poli)
    {
        $data = $request->validate([
            'nama' => 'sometimes|string|max:255',
            'deskripsi' => 'sometimes|string',
        ]);

        $poli->update($data);

        return response()->json(['success' => true, 'data' => $poli]);
    }

    /**
     * API: hapus poli.
     */
    public function destroy(poli $poli)
    {
        $poli->delete();
        return response()->json(['success' => true]);
    }
}
