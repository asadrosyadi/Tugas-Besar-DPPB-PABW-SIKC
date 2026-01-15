<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required'
        ]);

        Ulasan::create([
            'user_id' => auth()->id(),
            'restaurant_id' => $request->restaurant_id,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim');
    }
}
