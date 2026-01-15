<?php

namespace Tests\Feature;

use App\Models\poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PoliPermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_poli()
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => Hash::make('password')]);

        $response = $this->actingAs($admin)->post(route('poli.store'), [
            'nama_poli' => 'Poli Test',
        ]);

        $response->assertRedirect(route('poli.index'));
        $this->assertDatabaseHas('polis', ['nama_poli' => 'Poli Test']);
    }

    public function test_user_cannot_create_poli()
    {
        $user = User::factory()->create(['role' => 'user', 'password' => Hash::make('password')]);

        $response = $this->actingAs($user)->post(route('poli.store'), [
            'nama_poli' => 'Forbidden',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('polis', ['nama_poli' => 'Forbidden']);
    }

    public function test_user_and_admin_can_delete_poli()
    {
        $p = poli::create(['nama_poli' => 'ToDelete']);

        $user = User::factory()->create(['role' => 'user', 'password' => Hash::make('password')]);
        $admin = User::factory()->create(['role' => 'admin', 'password' => Hash::make('password')]);

        $resp1 = $this->actingAs($user)->delete(route('poli.destroy', $p->id));
        $resp1->assertRedirect(route('poli.index'));
        $this->assertDatabaseMissing('polis', ['nama_poli' => 'ToDelete']);

        // create again
        $p2 = poli::create(['nama_poli' => 'ToDelete2']);
        $resp2 = $this->actingAs($admin)->delete(route('poli.destroy', $p2->id));
        $resp2->assertRedirect(route('poli.index'));
        $this->assertDatabaseMissing('polis', ['nama_poli' => 'ToDelete2']);
    }
}
