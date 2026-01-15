<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\LokasiParkir;
use App\Models\Reservasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return view('dashboard');
        }

        $wilayah = LokasiParkir::all()->groupBy('alamat');
        
        $reservasiAktif = Reservasi::where('user_id', auth()->id())
                                    ->whereIn('status', ['paid'])
                                    ->get();

        return view('dashboard', compact('wilayah', 'reservasiAktif'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lokasi_id' => 'required',
            'plat_nomor' => 'required|string|max:15', 
            'jam_mulai' => 'required',
            'durasi' => 'required|integer',
            'tanggal_reservasi' => 'required|date',
        ]);

        $lokasi = LokasiParkir::find($request->lokasi_id);

        if ($lokasi->slot_tersedia <= 0) {
            return back()->with('error', 'Maaf, slot parkir sudah penuh!');
        }

        $reservasi = Reservasi::create([
            'user_id' => auth()->id(),
            'lokasi_id' => $request->lokasi_id,
            'plat_nomor' => strtoupper($request->plat_nomor),
            'lantai' => 'Area Parkir', 
            'jam_mulai' => $request->jam_mulai,
            'durasi' => $request->durasi,
            'tanggal_reservasi' => $request->tanggal_reservasi,
            'status' => 'paid',
        ]);

        $totalBayar = $lokasi->harga_per_jam * $request->durasi;

        Pembayaran::create([
            'reservasi_id' => $reservasi->id,
            'total_bayar' => $totalBayar,
            'metode_pembayaran' => 'QRIS',
            'status_pembayaran' => 'success',
            'waktu_bayar' => now(),
        ]);

        $lokasi->decrement('slot_tersedia');

        return back()->with('success_reservasi', $reservasi->id);
    }

    public function finish(Reservasi $reservasi)
    {
        $reservasi->update(['status' => 'completed']);

        $lokasi = LokasiParkir::find($reservasi->lokasi_id);
        $lokasi->increment('slot_tersedia');

        return back()->with('success', 'Terima kasih, hati-hati di jalan!');
    }

    public function myTickets()
    {
        $tiket = Reservasi::where('user_id', auth()->id())
                          ->where('status', 'paid')
                          ->with('lokasi')
                          ->latest()
                          ->get();
                          
        return view('user.tiket', compact('tiket'));
    }

    public function history()
    {
        $riwayat = Reservasi::where('user_id', auth()->id())
                            ->where('status', 'completed')
                            ->with('lokasi')
                            ->latest()
                            ->get();

        return view('user.aktivitas', compact('riwayat'));
    }
}