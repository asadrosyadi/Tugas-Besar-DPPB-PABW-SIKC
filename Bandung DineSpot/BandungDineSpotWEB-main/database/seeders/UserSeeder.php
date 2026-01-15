<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin BandungDineSpot',
            'email' => 'admin@bandungdinespot.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // RESTORAN
        User::create([
            'name' => 'Restoran Contoh',
            'email' => 'resto@bandungdinespot.com',
            'password' => Hash::make('resto123'),
            'role' => 'restoran',
        ]);

        // USER
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@bandungdinespot.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);
    }
}
