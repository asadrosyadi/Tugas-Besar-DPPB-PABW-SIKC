<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TourGuide;
use App\Models\User;

class TourGuideSeeder extends Seeder
{
    public function run()
    {
        $provider = User::where('role', 'tour_guide')->first();
        if (! $provider) {
            $provider = User::create([
                'name' => 'Tour Guide Provider',
                'email' => 'guide@tour.test',
                'password' => bcrypt('password'),
                'role' => 'tour_guide',
            ]);
        }

        $guides = [
            ['name' => 'Guide A', 'description' => 'Guide lokal berpengalaman', 'location' => 'Kota A', 'price_per_day' => 300000, 'languages' => 'ID,EN', 'experience_years' => 5, 'is_active' => true],
            ['name' => 'Guide B', 'description' => 'Ahli sejarah lokal', 'location' => 'Kota B', 'price_per_day' => 250000, 'languages' => 'ID', 'experience_years' => 3, 'is_active' => true],
        ];

        foreach ($guides as $g) {
            TourGuide::firstOrCreate([
                'name' => $g['name']
            ], array_merge($g, ['user_id' => $provider->id]));
        }
    }
}
