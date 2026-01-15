<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Antrian;
use App\Models\User;
use App\Models\Puskesmas;
use App\Models\Poli;
use Carbon\Carbon;

class AntrianSeeder extends Seeder
{
    public function run()
    {
        $user = User::first();
        $pusk = Puskesmas::first();
        $poli = Poli::first();

        if (!$user || !$pusk || !$poli) return;

        $date = Carbon::today()->toDateString();

        for ($i = 1; $i <= 5; $i++) {
            Antrian::updateOrCreate([
                'puskesmas_id' => $pusk->id,
                'poli_id' => $poli->id,
                'queue_date' => $date,
                'queue_number' => $i,
            ], [
                'user_id' => $user->id,
                'status' => 'waiting',
            ]);
        }
    }
}
