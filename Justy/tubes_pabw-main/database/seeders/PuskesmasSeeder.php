<?php

namespace Database\Seeders;

use App\Models\Puskesmas;
use Illuminate\Database\Seeder;

class PuskesmasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama_puskesmas' => 'Puskesmas A'],
            ['nama_puskesmas' => 'Puskesmas B'],
            ['nama_puskesmas' => 'Puskesmas C'],
        ];

        foreach ($data as $item) {
            Puskesmas::create($item);
        }
    }
}
