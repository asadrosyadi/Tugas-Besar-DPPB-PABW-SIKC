<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::latest()->paginate(10);
        return view('admin.kategoris.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategoris.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:kategoris,nama'],
            'deskripsi' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'], // max 2MB
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('kategoris', 'public');
        }

        Kategori::create($data);

        return redirect()
            ->route('admin.kategoris.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategoris.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama' => ['required','string','max:255','unique:kategoris,nama,' . $kategori->id],
            'deskripsi' => ['nullable','string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($kategori->thumbnail) {
                Storage::disk('public')->delete($kategori->thumbnail);
            }

            $data['thumbnail'] = $request->file('thumbnail')->store('kategoris', 'public');
        }

        $kategori->update($data);

        return redirect()
            ->route('admin.kategoris.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->thumbnail) {
            Storage::disk('public')->delete($kategori->thumbnail);
        }

        $kategori->delete();

        return redirect()
            ->route('admin.kategoris.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    public function show(Kategori $kategori)
    {
        return redirect()->route('admin.kategoris.index');
    }
}
