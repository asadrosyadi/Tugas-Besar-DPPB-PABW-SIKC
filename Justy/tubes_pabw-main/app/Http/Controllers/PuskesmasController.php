<?php

namespace App\Http\Controllers;

use App\Models\Puskesmas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PuskesmasController extends Controller
{
    /**
     * Controller untuk mengelola data Puskesmas.
     *
     * Hanya admin yang boleh membuat, mengedit, atau menghapus Puskesmas.
     */
    public function __construct()
    {
        // Middleware memastikan hanya admin yang bisa akses create/store/edit/update
        $this->middleware(\App\Http\Middleware\EnsureUserHasRole::class . ':admin')->only(['create','store','edit','update']);
    }

    /**
     * Tampilkan daftar semua Puskesmas.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil semua data puskesmas dan tampilkan pada view index
        $allPuskesmas = Puskesmas::all();
        return view('puskesmas.index', compact('allPuskesmas'));
    }

    /**
     * Tampilkan form untuk membuat Puskesmas baru.
     */
    public function create()
    {
        return view('puskesmas.create');
    }

    /**
     * Simpan Puskesmas baru ke database.
     *
     * Memvalidasi input lalu membuat record baru dan menampilkan pesan sukses.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_puskesmas' => 'required|string|max:255',
        ]);

        Puskesmas::create($validatedData);

        return redirect()->route('puskesmas.index')->with('success', 'Puskesmas berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail sebuah Puskesmas.
     */
    public function show(Puskesmas $puskesma)
    {
        return view('puskesmas.show', compact('puskesma'));
    }

    /**
     * Tampilkan form edit untuk sebuah Puskesmas.
     */
    public function edit(Puskesmas $puskesma)
    {
        return view('puskesmas.edit', compact('puskesma'));
    }

    /**
     * Update data Puskesmas.
     *
     * Memvalidasi input lalu memperbarui record yang dipilih.
     */
    public function update(Request $request, Puskesmas $puskesma)
    {
        $validatedData = $request->validate([
            'nama_puskesmas' => 'required|string|max:255',
        ]);

        $puskesma->update($validatedData);

        return redirect()->route('puskesmas.index')->with('success', 'Puskesmas berhasil diperbarui.');
    }

    /**
     * Hapus Puskesmas dari database.
     *
     * Menambahkan log untuk memudahkan debugging.
     */
    public function destroy(Puskesmas $puskesma)
    {
        Log::info('Puskesmas destroy called', ['id' => $puskesma->id]);
        $puskesma->delete();
        Log::info('Puskesmas deleted (exists?)', ['exists' => Puskesmas::where('id', $puskesma->id)->exists()]);

        return redirect()->route('puskesmas.index');
    }
}
