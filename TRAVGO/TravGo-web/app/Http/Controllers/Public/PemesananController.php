<?php
namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index()
    {
        $pemesanans = Pemesanan::with('paket.kategori')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pengunjung.pemesanans.index', compact('pemesanans'));
    }

    public function create(Paket $paket)
    {
        abort_unless($paket->aktif, 404);

        return view('pengunjung.pemesanans.create', compact('paket'));
    }

    public function store(Request $request, Paket $paket)
    {
        abort_unless($paket->aktif, 404);

        $data = $request->validate([
            'nama_pemesan' => ['required','string','max:255'],
            'no_hp' => ['required','string','max:30'],
            'tanggal_berangkat' => ['required','date','after_or_equal:today'],
            'jumlah_orang' => ['required','integer','min:1','max:50'],
            'catatan' => ['nullable','string','max:1000'],
        ]);

        $hargaSatuan = (int) $paket->harga;
        $totalHarga  = $hargaSatuan * (int) $data['jumlah_orang'];

        Pemesanan::create([
            'user_id' => auth()->id(),
            'paket_id' => $paket->id,
            'nama_pemesan' => $data['nama_pemesan'],
            'no_hp' => $data['no_hp'],
            'tanggal_berangkat' => $data['tanggal_berangkat'],
            'jumlah_orang' => $data['jumlah_orang'],
            'harga_satuan' => $hargaSatuan,
            'total_harga' => $totalHarga,
            'status' => 'pending',
            'catatan' => $data['catatan'] ?? null,
        ]);

        return redirect()
            ->route('pengunjung.pemesanans.index')
            ->with('success', 'Pemesanan berhasil dibuat. Menunggu konfirmasi admin.');
    }
}
