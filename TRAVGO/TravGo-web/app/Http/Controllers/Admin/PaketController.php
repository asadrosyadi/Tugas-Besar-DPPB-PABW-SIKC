<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = \App\Models\Paket::with('kategori')->latest()->paginate(10);
        return view('admin.pakets.index', compact('pakets'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('admin.pakets.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'durasi_hari' => ['required', 'integer', 'min:1'],
            'harga' => ['required', 'integer', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'aktif' => ['nullable'],
        ]);

        $slug = Str::slug($data['nama']);
        $base = $slug;
        $i = 1;
        while (Paket::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        $data['slug'] = $slug;

        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('pakets', 'public');
        }

        Paket::create($data);

        return redirect()->route('admin.pakets.index')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Paket $paket)
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('admin.pakets.edit', compact('paket', 'kategoris'));
    }

    public function update(Request $request, Paket $paket)
    {
        $data = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'durasi_hari' => ['required', 'integer', 'min:1'],
            'harga' => ['required', 'integer', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'aktif' => ['nullable'],
        ]);

        if ($data['nama'] !== $paket->nama) {
            $slug = Str::slug($data['nama']);
            $base = $slug;
            $i = 1;
            while (Paket::where('slug', $slug)->where('id', '!=', $paket->id)->exists()) {
                $slug = $base . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('thumbnail')) {
            if ($paket->thumbnail) {
                Storage::disk('public')->delete($paket->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('pakets', 'public');
        }

        $paket->update($data);

        return redirect()->route('admin.pakets.index')->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Paket $paket)
    {
        if ($paket->thumbnail) {
            Storage::disk('public')->delete($paket->thumbnail);
        }

        $paket->delete();

        return redirect()->route('admin.pakets.index')->with('success', 'Paket berhasil dihapus.');
    }

    public function show(Paket $paket)
    {
        return redirect()->route('admin.pakets.index');
    }
}
