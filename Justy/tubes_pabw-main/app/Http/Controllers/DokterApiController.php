<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dokter;

class DokterApiController extends Controller
{
    public function index()
    {
        return response()->json(['success' => true, 'data' => Dokter::all()]);
    }

    public function show(Dokter $dokter)
    {
        return response()->json(['success' => true, 'data' => $dokter]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_dokter' => 'required|max:255',
            'No_Telp' => 'required|digits_between:9,15',
            'jenis_kelamin' => 'required|max:225',
            'puskesmas_id' => 'required|exists:puskesmas,id',
            'poli_id' => 'required|exists:polis,id',
        ]);

        $dokter = Dokter::create($data);

        return response()->json(['success' => true, 'data' => $dokter], 201);
    }

    public function update(Request $request, Dokter $dokter)
    {
        $data = $request->validate([
            'nama_dokter' => 'sometimes|max:255',
            'No_Telp' => 'sometimes|digits_between:9,15',
            'jenis_kelamin' => 'sometimes|max:225',
            'puskesmas_id' => 'sometimes|exists:puskesmas,id',
            'poli_id' => 'sometimes|exists:polis,id',
        ]);

        $dokter->update($data);

        return response()->json(['success' => true, 'data' => $dokter]);
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return response()->json(['success' => true]);
    }
}
