<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penginapan;
use App\Models\User;

class PenginapanSeeder extends Seeder
{
    public function run()
    {
        $provider = User::where('role', 'penyedia_penginapan')->first();
        if (! $provider) {
            $provider = User::create([
                'name' => 'Penyedia Penginapan',
                'email' => 'penyedia@penginapan.test',
                'password' => bcrypt('password'),
                'role' => 'penyedia_penginapan',
            ]);
        }

        $samples = [
            ['name' => 'Hotel Sentosa', 'description' => 'Hotel nyaman di pusat kota', 'location' => 'Kota A', 'facilities' => 'AC,Wifi,Restoran', 'is_active' => true],
            ['name' => 'Homestay Rasa Rumah', 'description' => 'Homestay hangat dan ramah', 'location' => 'Desa B', 'facilities' => 'Sarapan,Parkir', 'is_active' => true],
        ];

        foreach ($samples as $s) {
            Penginapan::firstOrCreate([
                'name' => $s['name']
            ], array_merge($s, ['user_id' => $provider->id]));
        }
    }
}
