<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $beritas = Berita::query()
            ->when($q, function ($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%")
                      ->orWhere('ringkasan', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.beritas.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.beritas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required','string','max:255'],
            'slug' => ['nullable','string','max:255','unique:beritas,slug'],
            'ringkasan' => ['nullable','string','max:500'],
            'konten' => ['nullable','string'],
            'thumbnail' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'published' => ['nullable'],
            'published_at' => ['nullable','date'],
        ]);

        $slug = $data['slug'] ?? Str::slug($data['judul']);
        if (Berita::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(5);
        }

        $path = null;
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('beritas', 'public');
        }

        Berita::create([
            'judul' => $data['judul'],
            'slug' => $slug,
            'ringkasan' => $data['ringkasan'] ?? null,
            'konten' => $data['konten'] ?? null,
            'thumbnail' => $path,
            'published' => $request->boolean('published'),
            'published_at' => $data['published_at'] ?? null,
        ]);

        return redirect()
            ->route('admin.beritas.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $berita)
    {
        return view('admin.beritas.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $data = $request->validate([
            'judul' => ['required','string','max:255'],
            'slug' => ['nullable','string','max:255','unique:beritas,slug,' . $berita->id],
            'ringkasan' => ['nullable','string','max:500'],
            'konten' => ['nullable','string'],
            'thumbnail' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'published' => ['nullable'],
            'published_at' => ['nullable','date'],
            'hapus_thumbnail' => ['nullable'],
        ]);

        $slug = $data['slug'] ?? Str::slug($data['judul']);

        $path = $berita->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($path) Storage::disk('public')->delete($path);
            $path = $request->file('thumbnail')->store('beritas', 'public');
        }

        if ($request->boolean('hapus_thumbnail')) {
            if ($path) Storage::disk('public')->delete($path);
            $path = null;
        }

        $berita->update([
            'judul' => $data['judul'],
            'slug' => $slug,
            'ringkasan' => $data['ringkasan'] ?? null,
            'konten' => $data['konten'] ?? null,
            'thumbnail' => $path,
            'published' => $request->boolean('published'),
            'published_at' => $data['published_at'] ?? null,
        ]);

        return redirect()
            ->route('admin.beritas.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->thumbnail) {
            Storage::disk('public')->delete($berita->thumbnail);
        }

        $berita->delete();

        return redirect()
            ->route('admin.beritas.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    public function show(Berita $berita)
    {
        return redirect()->route('admin.beritas.index');
    }
}
