<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LokasiParkir; 
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasi = LokasiParkir::all(); 
        return view('admin.lokasi.index', ['lokasi' => $lokasi]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required',
            'alamat' => 'required',
            'total_kapasitas' => 'required|integer',
            'harga_per_jam' => 'required|numeric',
        ]);

        LokasiParkir::create([
            'nama_lokasi' => $request->nama_lokasi,
            'alamat' => $request->alamat,
            'total_kapasitas' => $request->total_kapasitas,
            'slot_tersedia' => $request->total_kapasitas, 
            'harga_per_jam' => $request->harga_per_jam,
        ]);

        return back()->with('success', 'Lokasi parkir berhasil ditambahkan!');
    }

    public function destroy(LokasiParkir $lokasi)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus.');
        }

        $lokasi->delete();
        return back()->with('success', 'Lokasi berhasil dihapus!');
    }
    
    public function update(Request $request, LokasiParkir $lokasi)
    {
    if (!auth()->user()->isAdmin()) { 
        abort(403);
    }

    $request->validate([
        'nama_lokasi' => 'required',
        'alamat' => 'required',
        'total_kapasitas' => 'required|integer',
        'harga_per_jam' => 'required|numeric',
    ]);

    $lokasi->update([
        'nama_lokasi' => $request->nama_lokasi,
        'alamat' => $request->alamat,
        'total_kapasitas' => $request->total_kapasitas,
        'slot_tersedia' => $request->total_kapasitas, 
        'harga_per_jam' => $request->harga_per_jam,
    ]);

    return back()->with('success', 'Data berhasil diperbarui!'); 
    }
}