<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $titles = [
            '5 Destinasi Wisata Tersembunyi di Indonesia',
            'Tips Hemat Traveling ke Luar Negeri',
            'Surganya Para Penyelam: Wakatobi',
            'Mengapa Solo Traveling Itu Menyenangkan?',
            'Festival Budaya Tahunan yang Wajib Dikunjungi',
        ];

        foreach ($titles as $index => $title) {
            Berita::create([
                'judul' => $title,
                'slug' => Str::slug($title) . '-' . uniqid(),
                'ringkasan' => 'Ringkasan menarik tentang ' . $title,
                'konten' => 'Ini adalah konten lengkap artikel mengenai ' . $title . '. Berisi tips, panduan, dan rekomendasi tempat terbaik.',
                'thumbnail' => null,
                'published' => true,
                'published_at' => now()->subDays($index * 2),
            ]);
        }
    }
}
