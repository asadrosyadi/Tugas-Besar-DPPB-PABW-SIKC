<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DokterCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_page_shows_puskesmas_and_poli_options()
    {
        // seed the DB
        $this->seed();

        // login as admin to access the create page
        $admin = \App\Models\User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get(route('dokter.create'));

        $response->assertStatus(200);
        $response->assertSee('Puskesmas A');
        $response->assertSee('Poli Umum');
    }
}
