<?php

namespace Database\Seeders;

use App\Models\paket;
use App\Models\Pemesanan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PemesananSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'pengunjung@example.com')->first();
        $paket = paket::first();

        if ($user && $paket) {
            Pemesanan::create([
                'user_id' => $user->id,
                'paket_id' => $paket->id,
                'nama_pemesan' => $user->name,
                'no_hp' => '08123456789',
                'tanggal_berangkat' => now()->subDays(5),
                'jumlah_orang' => 2,
                'harga_satuan' => $paket->harga,
                'total_harga' => $paket->harga * 2,
                'status' => 'selesai',
                'catatan' => 'Liburan seru tahun lalu',
            ]);

            Pemesanan::create([
                'user_id' => $user->id,
                'paket_id' => $paket->id,
                'nama_pemesan' => $user->name,
                'no_hp' => '08123456789',
                'tanggal_berangkat' => now()->addDays(10),
                'jumlah_orang' => 1,
                'harga_satuan' => $paket->harga,
                'total_harga' => $paket->harga * 1,
                'status' => 'pending',
                'catatan' => 'Rencana liburan mendatang',
            ]);
        }
    }
}
