<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function create(Pemesanan $pemesanan)
    {
        if ($pemesanan->user_id !== auth()->id()) {
            abort(403);
        }

        if ($pemesanan->status !== 'selesai') {
            return redirect()->back()->with('error', 'Pesanan belum selesai.');
        }

        if ($pemesanan->ulasan) {
            return redirect()->back()->with('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        return view('ulasan.create', compact('pemesanan'));
    }

    public function store(Request $request, Pemesanan $pemesanan)
    {
        if ($pemesanan->user_id !== auth()->id() || $pemesanan->status !== 'selesai' || $pemesanan->ulasan) {
            abort(403);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        Ulasan::create([
            'user_id' => auth()->id(),
            'paket_id' => $pemesanan->paket_id,
            'pemesanan_id' => $pemesanan->id,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('pengunjung.pemesanans.index')->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
