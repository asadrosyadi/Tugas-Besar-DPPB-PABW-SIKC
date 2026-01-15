<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $user = User::firstOrCreate(
            ['email' => 'pengunjung@example.com'],
            ['name' => 'Pengunjung', 'password' => bcrypt('password')]
        );

        if (!$user->hasRole('pengunjung')) {
            $user->assignRole('pengunjung');
        }

        $this->call(PaketSeeder::class);

        $this->call(BeritaSeeder::class);

        $this->call(PemesananSeeder::class);
    }
}
