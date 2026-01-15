<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UsersTableSeeder::class,
            WisataSeeder::class,
            PenginapanSeeder::class,
            KamarSeeder::class,
            TourGuideSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
