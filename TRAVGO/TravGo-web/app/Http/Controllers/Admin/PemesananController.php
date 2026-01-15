<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index()
    {
        $pemesanans = Pemesanan::with(['user','paket'])
            ->latest()
            ->paginate(10);

        return view('admin.pemesanans.index', compact('pemesanans'));
    }

    public function updateStatus(Request $request, Pemesanan $pemesanan)
    {
        $request->validate([
            'status' => ['required','in:pending,diproses,selesai,batal']
        ]);

        $pemesanan->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status pemesanan diperbarui');
    }
}
