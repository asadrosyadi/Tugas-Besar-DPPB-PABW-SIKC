<?php

namespace Tests\Feature;

use App\Models\Puskesmas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PuskesmasPermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_puskesmas()
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => Hash::make('password')]);

        $response = $this->actingAs($admin)->post(route('puskesmas.store'), [
            'nama_puskesmas' => 'Puskesmas Test',
        ]);

        $response->assertRedirect(route('puskesmas.index'));
        $this->assertDatabaseHas('puskesmas', ['nama_puskesmas' => 'Puskesmas Test']);
    }

    public function test_user_cannot_create_puskesmas()
    {
        $user = User::factory()->create(['role' => 'user', 'password' => Hash::make('password')]);

        $response = $this->actingAs($user)->post(route('puskesmas.store'), [
            'nama_puskesmas' => 'Forbidden',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('puskesmas', ['nama_puskesmas' => 'Forbidden']);
    }

    public function test_user_and_admin_can_delete_puskesmas()
    {
        $p = Puskesmas::create(['nama_puskesmas' => 'ToDelete']);

        $user = User::factory()->create(['role' => 'user', 'password' => Hash::make('password')]);
        $admin = User::factory()->create(['role' => 'admin', 'password' => Hash::make('password')]);

        $resp1 = $this->actingAs($user)->delete(route('puskesmas.destroy', $p->id));
        $resp1->assertRedirect(route('puskesmas.index'));
        $this->assertDatabaseMissing('puskesmas', ['nama_puskesmas' => 'ToDelete']);

        // create again
        $p2 = Puskesmas::create(['nama_puskesmas' => 'ToDelete2']);
        $resp2 = $this->actingAs($admin)->delete(route('puskesmas.destroy', $p2->id));
        $resp2->assertRedirect(route('puskesmas.index'));
        $this->assertDatabaseMissing('puskesmas', ['nama_puskesmas' => 'ToDelete2']);
    }
}
