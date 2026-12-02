<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_pelanggan_cannot_access_admin_dashboard(): void
    {
        $pelanggan = User::where('email', 'pelanggan@wisatakita.id')->first();

        $response = $this->actingAs($pelanggan)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_petugas_cannot_access_admin_settings(): void
    {
        $petugas = User::where('email', 'petugas@wisatakita.id')->first();

        $response = $this->actingAs($petugas)->get('/admin/pengaturan');

        $response->assertStatus(403);
    }

    public function test_petugas_cannot_access_admin_destinations(): void
    {
        $petugas = User::where('email', 'petugas@wisatakita.id')->first();

        $response = $this->actingAs($petugas)->get('/admin/wisata');

        $response->assertStatus(403);
    }

    public function test_pelanggan_cannot_access_petugas_scanner(): void
    {
        $pelanggan = User::where('email', 'pelanggan@wisatakita.id')->first();

        $response = $this->actingAs($pelanggan)->get('/petugas/scan');

        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_destinations(): void
    {
        $admin = User::where('email', 'admin@wisatakita.id')->first();

        $response = $this->actingAs($admin)->get('/admin/wisata');

        $response->assertStatus(200);
    }

    public function test_guests_are_redirected_to_login_for_protected_routes(): void
    {
        $response = $this->get('/pelanggan/dashboard');

        $response->assertRedirect('/login');
    }
}
