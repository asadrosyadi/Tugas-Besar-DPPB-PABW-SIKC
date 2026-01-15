<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Puskesmas;

class PuskesmasApiController extends Controller
{
    public function index()
    {
        return response()->json(['success' => true, 'data' => Puskesmas::all()]);
    }

    public function show(Puskesmas $puskesmas)
    {
        return response()->json(['success' => true, 'data' => $puskesmas]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string',
        ]);

        $pusk = Puskesmas::create($data);

        return response()->json(['success' => true, 'data' => $pusk], 201);
    }

    public function update(Request $request, Puskesmas $puskesmas)
    {
        $data = $request->validate([
            'nama' => 'sometimes|string|max:255',
            'alamat' => 'sometimes|string',
        ]);

        $puskesmas->update($data);

        return response()->json(['success' => true, 'data' => $puskesmas]);
    }

    public function destroy(Puskesmas $puskesmas)
    {
        $puskesmas->delete();
        return response()->json(['success' => true]);
    }
}
