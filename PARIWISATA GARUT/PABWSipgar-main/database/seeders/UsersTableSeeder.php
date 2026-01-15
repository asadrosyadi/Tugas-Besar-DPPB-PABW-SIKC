<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Test user (pengunjung)
        User::firstOrCreate([
            'email' => 'test@example.com'
        ], [
            'name' => 'Test User',
            'password' => bcrypt('password'),
            'role' => 'pengunjung',
        ]);

        // Penyedia Wisata
        User::firstOrCreate(['email' => 'penyedia@wisata.test'], [
            'name' => 'Penyedia Wisata',
            'password' => bcrypt('password'),
            'role' => 'penyedia_wisata',
        ]);

        // Penyedia Penginapan
        User::firstOrCreate(['email' => 'penyedia@penginapan.test'], [
            'name' => 'Penyedia Penginapan',
            'password' => bcrypt('password'),
            'role' => 'penyedia_penginapan',
        ]);

        // Tour Guide provider
        User::firstOrCreate(['email' => 'guide@tour.test'], [
            'name' => 'Tour Guide Provider',
            'password' => bcrypt('password'),
            'role' => 'tour_guide',
        ]);

        // // Kurir
        // User::firstOrCreate(['email' => 'kurir@test'], [
        //     'name' => 'Kurir',
        //     'password' => bcrypt('password'),
        //     'role' => 'kurir',
        // ]);
    }
}
