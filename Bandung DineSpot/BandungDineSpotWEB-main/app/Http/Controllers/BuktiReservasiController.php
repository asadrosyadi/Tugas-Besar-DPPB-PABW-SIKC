<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Barryvdh\DomPDF\Facade\Pdf; // ⬅️ INI WAJIB
use Illuminate\Http\Request;

class BuktiReservasiController extends Controller
{
    public function download(Reservasi $reservasi)
    {
        if ($reservasi->user_id !== auth()->id()) {
            abort(403);
        }

        if (
            $reservasi->status !== 'diterima' ||
            ! $reservasi->pembayaran ||
            $reservasi->pembayaran->status !== 'paid'
        ) {
            abort(403);
        }

        $pdf = Pdf::loadView(
            'pdf.bukti-reservasi',
            compact('reservasi')
        );

        return $pdf->download(
            'Bukti_Reservasi_' . $reservasi->id . '.pdf'
        );
    }
}
