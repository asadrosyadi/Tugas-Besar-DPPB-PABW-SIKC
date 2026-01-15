<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;
use App\Models\Puskesmas;
use App\Models\Poli;


class DokterController extends Controller
{
    /**
     * Controller untuk mengelola Dokter.
     *
     * Hanya admin yang bisa membuat, mengedit, atau menghapus data Dokter.
     */
    public function __construct()
    {
        $this->middleware(\App\Http\Middleware\EnsureUserHasRole::class . ':admin')->only(['create','store','edit','update']);
    }

    /**
     * Tampilkan daftar semua dokter.
     */
    public function index()
    {
        $allDokter = Dokter::all();
        return view('dokter.index', compact('allDokter'));
    }

    /**
     * Tampilkan form pembuatan dokter baru.
     *
     * Mengambil daftar puskesmas dan poli untuk pilihan relasi.
     */
    public function create()
    {
        $puskesmas = Puskesmas::all();
        $poli = Poli::all();
        return view('dokter.create', compact('puskesmas','poli'));
    }

    /**
     * Simpan dokter baru.
     *
     * Validasi input lalu buat record dokter.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_dokter' => 'required|max:255',
            'No_Telp' => 'required|digits_between:9,15',
            'jenis_kelamin' => 'required|max:225',
            'puskesmas_id' => 'required',
            'poli_id' => 'required',

        ]);

        Dokter::create($validatedData);

        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail dokter.
     */
    public function show(dokter $dokter)
    {
        return view('dokter.show', compact('dokter'));
    }

    /**
     * Tampilkan form edit dokter.
     */
    public function edit(Dokter $dokter)
    {
        $puskesmas = Puskesmas::all();
        $poli = Poli::all();
        return view('dokter.edit', compact('dokter','puskesmas','poli'));
    }

    /**
     * Perbarui data dokter.
     *
     * Memeriksa jika user admin, lalu memvalidasi dan menyimpan perubahan.
     */
    public function update(Request $request, dokter $dokter)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $validatedData = $request->validate([
            'nama_dokter' => 'required|max:255',
            'No_Telp' => 'required|digits_between:9,15',
            'jenis_kelamin' => 'required|max:225',
            'puskesmas_id' => 'required',
            'poli_id' => 'required',
        ]);

        $dokter->update($validatedData);

        return redirect()->route('dokter.index')->with('success', 'Dokter berhasil diperbarui.');
    }

    /**
     * Hapus dokter dari database.
     */
    public function destroy(dokter $dokter)
    {
        $dokter->delete();
        return redirect()->route('dokter.index');
    }
}
