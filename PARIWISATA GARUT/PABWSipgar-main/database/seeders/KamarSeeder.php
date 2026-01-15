<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kamar;
use App\Models\Penginapan;

class KamarSeeder extends Seeder
{
    public function run()
    {
        $penginapan = Penginapan::first();
        if (! $penginapan) return;

        $rooms = [
            ['type' => 'Standard', 'price_per_night' => 200000, 'total_beds' => 2, 'capacity' => 2, 'stock' => 10, 'facilities' => 'AC,TV', 'image' => null],
            ['type' => 'Deluxe', 'price_per_night' => 350000, 'total_beds' => 3, 'capacity' => 3, 'stock' => 10, 'facilities' => 'AC,TV,Mini Bar', 'image' => null],
        ];

        foreach ($rooms as $r) {
            $data = array_merge($r, [
                'penginapan_id' => $penginapan->id,
                'name' => $penginapan->name . ' - ' . $r['type'],
            ]);

            Kamar::firstOrCreate([
                'penginapan_id' => $penginapan->id,
                'type' => $r['type']
            ], $data);
        }
    }
}
