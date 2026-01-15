<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::where('published', true)
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return response()->json($beritas);
    }

    public function show($id)
    {
        $berita = Berita::where('published', true)->find($id);

        if (!$berita) {
            return response()->json(['message' => 'Berita not found'], 404);
        }

        return response()->json($berita);
    }
}
