<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\Http\Request;

class PoliController extends Controller
{
    /**
     * Controller untuk mengelola data Poli.
     *
     * Hanya admin yang boleh membuat atau mengubah data Poli.
     */
    public function __construct()
    {
        $this->middleware(\App\Http\Middleware\EnsureUserHasRole::class . ':admin')->only(['create','store','edit','update']);
    }

    /**
     * Tampilkan daftar semua poli.
     */
    public function index()
    {
        $allPoli = Poli::all();
        return view('poli.index', compact('allPoli'));
    }

    /**
     * Tampilkan form untuk menambah poli baru.
     */
    public function create()
    {
        return view('poli.create');
    }

    /**
     * Simpan poli baru ke database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_poli' => 'required|string|max:255',
        ]);

        Poli::create($validatedData);

        return redirect()->route('poli.index')->with('success', 'Poli berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail poli tertentu.
     */
    public function show(poli $poli)
    {
        return view('poli.show', compact('poli'));
    }

    /**
     * Tampilkan form edit untuk poli.
     */
    public function edit(poli $poli)
    {
        return view('poli.edit', compact('poli'));
    }

    /**
     * Perbarui data poli.
     */
    public function update(Request $request, poli $poli)
    {
        $validatedData = $request->validate([
            'nama_poli' => 'required|string|max:255',
        ]);

        $poli->update($validatedData);

        return redirect()->route('poli.index')->with('success', 'Poli berhasil diperbarui.');
    }

    /**
     * Hapus poli dari database.
     */
    public function destroy(poli $poli)
    {
        $poli->delete();
        return redirect()->route('poli.index');
    }
}
