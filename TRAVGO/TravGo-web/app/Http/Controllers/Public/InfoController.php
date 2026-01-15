<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class InfoController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $beritas = Berita::query()
            ->where('published', true)
            ->when($q, function ($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%")
                      ->orWhere('ringkasan', 'like', "%{$q}%");
            })
            ->latest('published_at')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pengunjung.info.index', compact('beritas'));
    }

    public function show(Berita $berita)
    {
        abort_unless($berita->published, 404);

        $lainnya = Berita::query()
            ->where('published', true)
            ->where('id', '!=', $berita->id)
            ->latest('published_at')
            ->latest()
            ->take(6)
            ->get();

        return view('pengunjung.info.show', compact('berita', 'lainnya'));
    }
}
