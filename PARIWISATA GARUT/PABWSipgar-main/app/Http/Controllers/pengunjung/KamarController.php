<?php

namespace App\Http\Controllers\pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Kamar;use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function show(Kamar $kamar)
    {
        $kamar->load('penginapan');

        return view('pengunjung.kamar.show', compact('kamar'));
    }

    public function orderSubmit(Request $request, Kamar $kamar)
{
    $request->validate([
        'start_date' => 'required|date',
        'nights'     => 'required|integer|min:1',
        'rooms'      => 'required|integer|min:1',
    ]);

    // Buat order
    $order = Order::create([
        'user_id' => Auth::id(),
        'status'  => 'pending',
    ]);

    // Tambahkan item order
    OrderItem::create([
        'order_id'      => $order->id,
        'service_id'    => $kamar->id,
        'service_type'  => 'kamar',
        'service_name'  => $kamar->name,
        'quantity'      => $request->rooms,
        'start_date'    => $request->start_date,
        'nights'        => $request->nights,
        'price'         => $kamar->price_per_night,
        'subtotal'      => $kamar->price_per_night * $request->rooms * $request->nights,
    ]);

    return redirect()->back()->with('success', 'Booking kamar berhasil!');
}
}
