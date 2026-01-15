<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wisata;
use App\Models\User;

class WisataSeeder extends Seeder
{
    public function run()
    {
        $provider = User::where('role', 'penyedia_wisata')->first();
        if (! $provider) {
            $provider = User::create([
                'name' => 'Penyedia Wisata',
                'email' => 'penyedia@wisata.test',
                'password' => bcrypt('password'),
                'role' => 'penyedia_wisata',
            ]);
        }

        $samples = [
            ['name' => 'Air Terjun Indah', 'description' => 'Pemandangan air terjun yang memukau', 'price' => 50000, 'quota' => 50, 'location' => 'Kabupaten A', 'category' => 'Alam', 'is_active' => true],
            ['name' => 'Cagar Budaya Kuno', 'description' => 'Situs sejarah dan budaya', 'price' => 30000, 'quota' => 100, 'location' => 'Kota B', 'category' => 'Budaya', 'is_active' => true],
            ['name' => 'Wisata Kuliner Nusantara', 'description' => 'Rangkaian kuliner lokal', 'price' => 15000, 'quota' => 200, 'location' => 'Kecamatan C', 'category' => 'Kuliner', 'is_active' => true],
        ];

        foreach ($samples as $s) {
            Wisata::firstOrCreate([
                'name' => $s['name']
            ], array_merge($s, ['user_id' => $provider->id]));
        }
    }
}
