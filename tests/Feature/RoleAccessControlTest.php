<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Province;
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

    public function test_pengelola_can_manage_own_destinations_with_required_province(): void
    {
        $pengelola = User::where('email', 'pengelola@wisatakita.id')->firstOrFail();
        $category = Category::firstOrFail();
        $jatim = Province::where('slug', 'jawa-timur')->firstOrFail();

        $this->actingAs($pengelola)
            ->get(route('pengelola.dashboard'))
            ->assertStatus(200);

        $this->actingAs($pengelola)
            ->get(route('pengelola.destinations.create'))
            ->assertStatus(200)
            ->assertSee('Jawa Timur')
            ->assertSee('Jawa Tengah')
            ->assertSee('Jawa Barat');

        // Wajib memilih provinsi
        $this->actingAs($pengelola)
            ->from(route('pengelola.destinations.create'))
            ->post(route('pengelola.destinations.store'), [
                'category_id' => $category->id,
                'name' => 'Wisata Pengelola Tanpa Provinsi',
                'location' => 'Malang',
                'description' => 'Deskripsi wisata yang cukup panjang untuk memenuhi syarat minimal karakter.',
                'ticket_price' => 30000,
                'daily_quota' => 150,
            ])
            ->assertSessionHasErrors('province_id');

        // Berhasil simpan jika provinsi dipilih
        $this->actingAs($pengelola)
            ->post(route('pengelola.destinations.store'), [
                'category_id' => $category->id,
                'province_id' => $jatim->id,
                'name' => 'Air Terjun Tumpak Sewu',
                'location' => 'Lumajang, Jawa Timur',
                'description' => 'Air terjun megah di kaki Gunung Semeru dengan panorama tebing melingkar.',
                'ticket_price' => 35000,
                'daily_quota' => 250,
                'is_active' => 1,
            ])
            ->assertRedirect(route('pengelola.destinations.index'));

        $created = Destination::where('name', 'Air Terjun Tumpak Sewu')->firstOrFail();
        $this->assertEquals($pengelola->id, $created->manager_id);
        $this->assertEquals($jatim->id, $created->province_id);

        // Pengelola tidak boleh mengakses panel admin atau edit milik orang lain
        $this->actingAs($pengelola)->get('/admin/dashboard')->assertStatus(403);

        $adminDestination = Destination::where('manager_id', '!=', $pengelola->id)->firstOrFail();
        $this->actingAs($pengelola)
            ->get(route('pengelola.destinations.edit', $adminDestination))
            ->assertStatus(403);
    }

    public function test_guests_are_redirected_to_login_for_protected_routes(): void
    {
        $response = $this->get('/pelanggan/dashboard');

        $response->assertRedirect('/login');
    }
}
