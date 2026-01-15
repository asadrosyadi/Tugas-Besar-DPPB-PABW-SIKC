<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Kategori;

class JelajahiController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::latest()->get();

        return view('pengunjung.jelajahi.index', compact('kategoris'));
    }

    public function show(Kategori $kategori)
    {
        $pakets = $kategori->pakets()
            ->where('aktif', true)
            ->latest()
            ->get();

        return view('pengunjung.jelajahi.show', compact('kategori', 'pakets'));
    }
}
