<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paket;
use App\Models\Kategori;

class PaketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = Kategori::firstOrCreate([
            'nama' => 'Wisata Bahari',
        ]);

        Paket::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Paket Wisata Pulau Bunaken',
            'slug' => 'paket-wisata-pulau-bunaken-' . uniqid(),
            'deskripsi' => 'Nikmati keindahan bawah laut Bunaken yang mempesona dengan paket wisata lengkap kami. Termasuk snorkeling, diving, dan akomodasi nyaman.',
            'durasi_hari' => 3,
            'harga' => 2500000,
            'thumbnail' => null, 
            'aktif' => true,
            'hotel_nama' => 'Hotel Bunaken',
            'rating' => 4.5,
            'kapasitas' => 2,
            'has_wifi' => true,
            'has_pool' => true,
            'has_restaurant' => true,
        ]);
        
        Paket::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Paket Gunung Bromo',
            'slug' => 'paket-gunung-bromo-' . uniqid(),
            'deskripsi' => 'Petualangan seru melihat matahari terbit di Gunung Bromo. Jeep tour dan trekking kawah.',
            'durasi_hari' => 2,
            'harga' => 1500000,
            'thumbnail' => null,
            'aktif' => true,
            'hotel_nama' => 'Bromo Permai',
            'rating' => 4.8,
            'kapasitas' => 4,
            'has_wifi' => true,
            'has_pool' => false,
            'has_restaurant' => true,
        ]);
    }
}
