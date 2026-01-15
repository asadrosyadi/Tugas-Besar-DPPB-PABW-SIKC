<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\Restaurant;

class ReservasiController extends Controller
{
    public function create(Request $request)
    {
        $restaurant = Restaurant::findOrFail($request->restaurant);

        return view('user.reservasi.create', compact('restaurant'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'restaurant_id'   => 'required|exists:restaurants,id',
            'waktu_reservasi' => 'required|date',
            'jumlah_tamu'     => 'required|integer|min:1',
            'catatan'         => 'nullable|string|max:255',
        ]);

        Reservasi::create([
            'user_id'         => auth()->id(),
            'restaurant_id'   => $request->restaurant_id,
            'waktu_reservasi' => $request->waktu_reservasi,
            'jumlah_tamu'     => $request->jumlah_tamu,
            'catatan'         => $request->catatan,
            'status'          => 'pending',
        ]);

        return redirect('/dashboard/user')
            ->with('success', 'Reservasi berhasil dibuat dan menunggu konfirmasi restoran.');
    }

    public function indexRestoran()
{
    $restaurant = auth()->user()->restaurant;

    $reservasis = Reservasi::where('restaurant_id', $restaurant->id)
        ->latest()
        ->get();

    return view('dashboard.restoran.reservasi', compact('reservasis'));
}

public function approve(Reservasi $reservasi)
{
    $reservasi->update(['status' => 'diterima']);
    return back()->with('success', 'Reservasi diterima.');
}

public function reject(Reservasi $reservasi)
{
    $reservasi->update(['status' => 'ditolak']);
    return back()->with('success', 'Reservasi ditolak.');
}

public function tandaiDatang(Reservasi $reservasi)
{
    if ($reservasi->restaurant_id !== auth()->user()->restaurant->id) {
        abort(403);
    }

    $reservasi->update([
        'status_kedatangan' => 'datang'
    ]);

    return back()->with('success', 'Status kedatangan diperbarui.');
}

public function tandaiTidakDatang(Reservasi $reservasi)
{
    if ($reservasi->restaurant->user_id !== auth()->id()) {
        abort(403);
    }

    $reservasi->update([
        'status_kedatangan' => 'tidak_datang'
    ]);

    return back()->with('success', 'Tamu ditandai tidak datang.');
}
public function datang(Reservasi $reservasi)
{
    $reservasi->update([
        'status_kedatangan' => 'datang'
    ]);

    return back()->with('success', 'Status kedatangan diperbarui.');
}

public function paymentForm(Reservasi $reservasi)
{
    if ($reservasi->user_id !== auth()->id()) {
        abort(403);
    }

    return view('reservasi.payment', compact('reservasi'));
}
public function paymentStore(Request $request, Reservasi $reservasi)
{
    if ($reservasi->user_id !== auth()->id()) {
        abort(403);
    }

    $request->validate([
        'payment_name'   => 'required|string',
        'payment_bank'   => 'required|string',
        'payment_amount' => 'required|numeric',
        'payment_proof'  => 'nullable|image|max:2048',
    ]);

    $data = [
        'payment_name'   => $request->payment_name,
        'payment_bank'   => $request->payment_bank,
        'payment_amount' => $request->payment_amount,
        'payment_status' => 'paid',
    ];

    if ($request->hasFile('payment_proof')) {
        $data['payment_proof'] = $request->file('payment_proof')
            ->store('payments', 'public');
    }

    $reservasi->update($data);

    return redirect()
        ->route('dashboard.user')
        ->with('success', 'Pembayaran berhasil dikirim.');
}



}
