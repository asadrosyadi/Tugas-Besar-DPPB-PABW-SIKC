<?php

namespace Tests\Feature;

use App\Models\dokter;
use App\Models\poli;
use App\Models\Puskesmas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DokterPermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_dokter()
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => Hash::make('password')]);
        $ps = Puskesmas::create(['nama_puskesmas' => 'PS']);
        $pl = poli::create(['nama_poli' => 'PL']);

        $response = $this->actingAs($admin)->post(route('dokter.store'), [
            'nama_dokter' => 'Dr Test',
            'No_Telp' => '08123456789',
            'jenis_kelamin' => 'Laki-laki',
            'puskesmas_id' => $ps->id,
            'poli_id' => $pl->id,
        ]);

        $response->assertRedirect(route('dokter.index'));
        $this->assertDatabaseHas('dokters', ['nama_dokter' => 'Dr Test']);
    }

    public function test_user_cannot_create_dokter()
    {
        $user = User::factory()->create(['role' => 'user', 'password' => Hash::make('password')]);
        $ps = Puskesmas::create(['nama_puskesmas' => 'PS']);
        $pl = poli::create(['nama_poli' => 'PL']);

        $response = $this->actingAs($user)->post(route('dokter.store'), [
            'nama_dokter' => 'Forbidden',
            'No_Telp' => '08123456789',
            'jenis_kelamin' => 'Laki-laki',
            'puskesmas_id' => $ps->id,
            'poli_id' => $pl->id,
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('dokters', ['nama_dokter' => 'Forbidden']);
    }

    public function test_user_and_admin_can_delete_dokter()
    {
        $ps = Puskesmas::create(['nama_puskesmas' => 'PS']);
        $pl = poli::create(['nama_poli' => 'PL']);
        $d = dokter::create(['nama_dokter' => 'ToDelete', 'No_Telp' => '08123456789', 'jenis_kelamin' => 'L', 'puskesmas_id' => $ps->id, 'poli_id' => $pl->id]);

        $user = User::factory()->create(['role' => 'user', 'password' => Hash::make('password')]);
        $admin = User::factory()->create(['role' => 'admin', 'password' => Hash::make('password')]);

        $resp1 = $this->actingAs($user)->delete(route('dokter.destroy', $d->id));
        $resp1->assertRedirect(route('dokter.index'));
        $this->assertDatabaseMissing('dokters', ['nama_dokter' => 'ToDelete']);

        // create again
        $d2 = dokter::create(['nama_dokter' => 'ToDelete2', 'No_Telp' => '08123456789', 'jenis_kelamin' => 'L', 'puskesmas_id' => $ps->id, 'poli_id' => $pl->id]);
        $resp2 = $this->actingAs($admin)->delete(route('dokter.destroy', $d2->id));
        $resp2->assertRedirect(route('dokter.index'));
        $this->assertDatabaseMissing('dokters', ['nama_dokter' => 'ToDelete2']);
    }
}
