<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function create(Reservasi $reservasi)
    {
        if ($reservasi->user_id !== auth()->id()) {
            abort(403);
        }

        return view('pembayaran.create', compact('reservasi'));
    }

    public function store(Request $request, Reservasi $reservasi)
    {
        if ($reservasi->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'nama_pengirim' => 'required|string|max:255',
            'bank_pengirim' => 'required|string|max:255',
            'jumlah'        => 'required|numeric|min:1',
            'bukti'         => 'nullable|image|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('bukti-pembayaran', 'public');
        }

        Pembayaran::create([
            'reservasi_id'   => $reservasi->id,
            'nama_pengirim'  => $request->nama_pengirim,
            'bank_pengirim'  => $request->bank_pengirim,
            'jumlah'         => $request->jumlah,
            'bukti_pembayaran' => $path,
            'status'         => 'paid',
            'paid_at'        => now(),
        ]);

        // update reservasi → sudah dibayar
        $reservasi->update([
            'payment_status' => 'paid'
        ]);

        return redirect()
            ->route('dashboard.user')
            ->with('success', 'Pembayaran berhasil, menunggu konfirmasi restoran.');
    }

    public function approve(Pembayaran $pembayaran)
    {
        $restaurant = auth()->user()->restaurant;

        if ($pembayaran->reservasi->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        if ($pembayaran->status !== 'unpaid') {
            return back()->with('error', 'Pembayaran tidak valid.');
        }

        $pembayaran->update([
            'status'  => 'paid',
            'paid_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Pembayaran berhasil diterima.');
    }

    public function refund(Pembayaran $pembayaran)
{
    $restaurant = auth()->user()->restaurant;

    if ($pembayaran->reservasi->restaurant_id !== $restaurant->id) {
        abort(403);
    }

    if ($pembayaran->status !== 'paid') {
        return back()->with('error', 'Pembayaran belum bisa direfund.');
    }

    // update pembayaran
    $pembayaran->update([
        'status' => 'refunded',
    ]);

    return back()->with('success', 'Dana berhasil direfund.');
}

}   
