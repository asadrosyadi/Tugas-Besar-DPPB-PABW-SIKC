<?php

namespace Database\Seeders;

use App\Models\poli;
use Illuminate\Database\Seeder;

class PoliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama_poli' => 'Poli Umum'],
            ['nama_poli' => 'Poli Gigi'],
            ['nama_poli' => 'Poli Anak'],
        ];

        foreach ($data as $item) {
            poli::create($item);
        }
    }
}
