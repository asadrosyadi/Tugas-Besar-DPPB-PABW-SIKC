<?php


namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class LaporanKeuanganController extends Controller
{
    public function uangMasuk()
    {
        $restaurant = auth()->user()->restaurant;

        $pembayarans = Pembayaran::with(['reservasi.user'])
            ->whereHas('reservasi', function ($q) use ($restaurant) {
                $q->where('restaurant_id', $restaurant->id);
            })
            ->where('status', 'paid')
            ->orderBy('paid_at', 'desc')
            ->get();

        $totalUangMasuk = $pembayarans->sum('jumlah');

        return view(
            'dashboard.restaurant.laporan-uang-masuk',
            compact('pembayarans', 'totalUangMasuk')
        );
    }
}
