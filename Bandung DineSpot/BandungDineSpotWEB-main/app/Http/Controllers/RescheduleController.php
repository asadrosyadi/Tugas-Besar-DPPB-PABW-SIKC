<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\RescheduleRequest;
use Illuminate\Http\Request;

class RescheduleController extends Controller
{
    public function store(Request $request, Reservasi $reservasi)
    {
        if ($reservasi->user_id !== auth()->id()) {
            abort(403);
        }

        // ❌ wajib sudah dibayar
        if (!$reservasi->pembayaran || $reservasi->pembayaran->status !== 'paid') {
            return back()->with(
                'error',
                'Reservasi harus dibayar sebelum mengajukan perubahan jadwal.'
            );
        }

        // ❌ tidak boleh jika sudah datang
        if ($reservasi->status_kedatangan === 'datang') {
            return back()->with(
                'error',
                'Reservasi yang sudah datang tidak dapat diubah jadwalnya.'
            );
        }

        // ❌ tidak boleh ada reschedule pending
        $pending = RescheduleRequest::where('reservasi_id', $reservasi->id)
            ->where('status', 'pending')
            ->exists();

        if ($pending) {
            return back()->with(
                'error',
                'Masih ada permintaan perubahan jadwal yang menunggu konfirmasi.'
            );
        }

        // validasi input
        $request->validate([
            'jadwal_baru' => 'required|date|after:now',
            'alasan'      => 'required|string|max:500',
        ]);

        // simpan request reschedule
        RescheduleRequest::create([
            'reservasi_id' => $reservasi->id,
            'jadwal_lama'  => $reservasi->waktu_reservasi,
            'jadwal_baru'  => $request->jadwal_baru,
            'alasan'       => $request->alasan,
            'status'       => 'pending',
        ]);

        return back()->with(
            'success',
            'Permintaan perubahan jadwal berhasil dikirim.'
        );
    }

    public function index()
    {
        $restaurant = auth()->user()->restaurant;

        if (!$restaurant) {
            abort(403);
        }

        $requests = RescheduleRequest::with(['reservasi.user'])
            ->whereHas('reservasi', function ($q) use ($restaurant) {
                $q->where('restaurant_id', $restaurant->id);
            })
            ->latest()
            ->get();

        return view('dashboard.restaurant.reschedule', compact('requests'));
    }

    public function approve(RescheduleRequest $reschedule)
    {
        $restaurant = auth()->user()->restaurant;

        if ($reschedule->reservasi->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        if ($reschedule->status !== 'pending') {
            return back()->with(
                'error',
                'Permintaan ini sudah diproses.'
            );
        }

        // update jadwal reservasi
        $reschedule->reservasi->update([
            'waktu_reservasi' => $reschedule->jadwal_baru,
        ]);

        // update status reschedule
        $reschedule->update([
            'status'           => 'approved',
            'ditanggapi_pada'  => now(),
        ]);

        return back()->with(
            'success',
            'Perubahan jadwal berhasil disetujui.'
        );
    }

    public function reject(RescheduleRequest $reschedule)
    {
        $restaurant = auth()->user()->restaurant;

        if ($reschedule->reservasi->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        if ($reschedule->status !== 'pending') {
            return back()->with(
                'error',
                'Permintaan ini sudah diproses.'
            );
        }

        $reschedule->update([
            'status'           => 'rejected',
            'ditanggapi_pada'  => now(),
        ]);

        return back()->with(
            'success',
            'Perubahan jadwal berhasil ditolak.'
        );
    }
}
