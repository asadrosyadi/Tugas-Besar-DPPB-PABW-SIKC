<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RekamMedis;
use App\Models\User;
use App\Models\Dokter;
use Carbon\Carbon;

class RekamMedisSeeder extends Seeder
{
    public function run()
    {
        $patient = User::first();
        $dokter = Dokter::first();

        if (!$patient) return;

        if (!$dokter) {
            $pusk = \App\Models\Puskesmas::first();
            $poli = \App\Models\Poli::first();
            $dokter = Dokter::create([
                'nama_dokter' => 'Dr. Seed',
                'No_Telp' => '08123456789',
                'jenis_kelamin' => 'L',
                'puskesmas_id' => $pusk ? $pusk->id : null,
                'poli_id' => $poli ? $poli->id : null,
            ]);
        }

        RekamMedis::create([
            'patient_id' => $patient->id,
            'dokter_id' => $dokter->id,
            'visit_date' => Carbon::now(),
            'diagnosis' => 'Contoh diagnosis',
            'treatment' => 'Contoh tindakan',
            'prescriptions' => 'Paracetamol 500mg',
            'created_by' => $patient->id,
        ]);
    }
}
