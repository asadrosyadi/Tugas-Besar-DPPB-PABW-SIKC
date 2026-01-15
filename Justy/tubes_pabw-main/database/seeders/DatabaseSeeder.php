<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder; 
use App\Models\User;
use Database\Seeders\PuskesmasSeeder;
use Database\Seeders\PoliSeeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'test@example.com'
        ], [
            'name' => 'User',
            'password' => Hash::make('User'),
            'role' => 'user',
        ]);

         User::updateOrCreate([
            'email' => 'admin@admin.com'
        ], [
            'name' => 'Admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // seed puskesmas and poli for tests and app
        $this->call([
            PuskesmasSeeder::class,
            PoliSeeder::class,
            // add sample antrian & rekam medis
            \Database\Seeders\AntrianSeeder::class,
            \Database\Seeders\RekamMedisSeeder::class,
        ]);
    }
}
