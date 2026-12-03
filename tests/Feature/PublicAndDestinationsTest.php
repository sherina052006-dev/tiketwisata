<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAndDestinationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_only_three_provinces_are_seeded(): void
    {
        $provinces = Province::query()->orderBy('id')->pluck('name')->all();

        $this->assertCount(3, $provinces);
        $this->assertEquals(['Jawa Timur', 'Jawa Tengah', 'Jawa Barat'], $provinces);
    }

    public function test_home_page_is_accessible_and_renders_destinations_and_province_filter(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('WisataKita');
        $response->assertSee('Semua Provinsi');
        $response->assertSee('Jawa Timur');
        $response->assertSee('Jawa Tengah');
        $response->assertSee('Jawa Barat');
        $response->assertSee('Gunung Bromo');
        $response->assertSee('Lihat Detail');
    }

    public function test_home_page_filters_destinations_by_province_and_search_query(): void
    {
        $jatimResponse = $this->get('/?province=jawa-timur');
        $jatimResponse->assertStatus(200);
        $jatimResponse->assertSee('Gunung Bromo');
        $jatimResponse->assertDontSee('Candi Borobudur');
        $jatimResponse->assertDontSee('Kawah Putih');

        $jatengResponse = $this->get('/?province=jawa-tengah');
        $jatengResponse->assertStatus(200);
        $jatengResponse->assertSee('Candi Borobudur');
        $jatengResponse->assertDontSee('Gunung Bromo');
        $jatengResponse->assertDontSee('Kawah Putih');

        $combinedResponse = $this->get('/?province=jawa-barat&q=Kawah');
        $combinedResponse->assertStatus(200);
        $combinedResponse->assertSee('Kawah Putih');
        $combinedResponse->assertDontSee('Kebun Raya');
        $combinedResponse->assertDontSee('Gunung Bromo');
    }

    public function test_destinations_catalog_page_works_with_province_and_search_filter(): void
    {
        $response = $this->get('/wisata?q=Bromo&province=jawa-timur');

        $response->assertStatus(200);
        $response->assertSee('Gunung Bromo');
        $response->assertDontSee('Candi Borobudur');
        $response->assertDontSee('Kawah Putih');

        $category = Category::where('slug', 'wisata-alam')->first();
        $catResponse = $this->get('/wisata?category=' . $category->slug . '&province=jawa-barat');
        $catResponse->assertStatus(200);
        $catResponse->assertSee('Kawah Putih');
        $catResponse->assertDontSee('Gunung Bromo');
    }

    public function test_destination_detail_page_is_accessible(): void
    {
        $destination = Destination::where('slug', 'taman-nasional-bromo-tengger-semeru')->first();

        $response = $this->get('/wisata/' . $destination->slug);

        $response->assertStatus(200);
        $response->assertSee($destination->name);
        $response->assertSee('Jawa Timur');
        $response->assertSee('Harga Tiket Masuk');
    }

    public function test_destination_quota_api_endpoint(): void
    {
        $destination = Destination::first();

        $response = $this->getJson("/wisata/{$destination->slug}/kuota?date=" . now()->toDateString());

        $response->assertStatus(200);
        $response->assertJsonStructure(['date', 'daily_quota', 'remaining_quota', 'unit_price']);
    }

    public function test_admin_can_create_and_update_destination_with_province(): void
    {
        $admin = User::where('email', 'admin@wisatakita.id')->first();
        $category = Category::first();
        $jatim = Province::where('slug', 'jawa-timur')->firstOrFail();
        $jabar = Province::where('slug', 'jawa-barat')->firstOrFail();

        $createResponse = $this->actingAs($admin)->post(route('admin.destinations.store'), [
            'category_id' => $category->id,
            'province_id' => $jatim->id,
            'name' => 'Pantai Balekambang Baru',
            'location' => 'Malang, Jawa Timur',
            'address' => 'Jl. Pantai Balekambang',
            'description' => 'Destinasi wisata pantai ikonik dengan pemandangan matahari terbenam yang indah.',
            'facilities_text' => 'Parkir, Toilet, Mushola',
            'ticket_price' => 15000,
            'daily_quota' => 500,
            'opening_hours' => '06:00 - 18:00 WIB',
            'is_active' => 1,
            'is_featured' => 1,
        ]);

        $createResponse->assertRedirect(route('admin.destinations.index'));
        $destination = Destination::where('name', 'Pantai Balekambang Baru')->firstOrFail();
        $this->assertEquals($jatim->id, $destination->province_id);

        $updateResponse = $this->actingAs($admin)->put(route('admin.destinations.update', $destination), [
            'category_id' => $category->id,
            'province_id' => $jabar->id,
            'name' => 'Pantai Pelabuhan Ratu Indah',
            'location' => 'Sukabumi, Jawa Barat',
            'address' => 'Jl. Raya Pelabuhan Ratu',
            'description' => 'Destinasi wisata pantai ikonik dengan pemandangan matahari terbenam yang indah sekali.',
            'facilities_text' => 'Parkir, Toilet, Mushola, Warung',
            'ticket_price' => 20000,
            'daily_quota' => 600,
            'opening_hours' => '06:00 - 18:30 WIB',
            'is_active' => 1,
            'is_featured' => 0,
        ]);

        $updateResponse->assertRedirect(route('admin.destinations.index'));
        $updateResponse->assertSessionHasNoErrors();

        $destination->refresh();
        $this->assertEquals('Pantai Pelabuhan Ratu Indah', $destination->name);
        $this->assertEquals($jabar->id, $destination->province_id);
        $this->assertEquals(20000, $destination->ticket_price);
        $this->assertEquals(600, $destination->daily_quota);
        $this->assertFalse($destination->is_featured);
    }

    public function test_destination_requires_province_when_saving(): void
    {
        $admin = User::where('email', 'admin@wisatakita.id')->first();
        $category = Category::first();

        $response = $this->actingAs($admin)
            ->from(route('admin.destinations.create'))
            ->post(route('admin.destinations.store'), [
                'category_id' => $category->id,
                'name' => 'Wisata Tanpa Provinsi',
                'location' => 'Bandung',
                'description' => 'Deskripsi wisata yang cukup panjang untuk validasi minimal dua puluh karakter.',
                'ticket_price' => 25000,
                'daily_quota' => 100,
            ]);

        $response->assertRedirect(route('admin.destinations.create'));
        $response->assertSessionHasErrors('province_id');
    }

    public function test_admin_can_view_and_manage_provinces(): void
    {
        $admin = User::where('email', 'admin@wisatakita.id')->first();
        $jateng = Province::where('slug', 'jawa-tengah')->firstOrFail();

        $indexResponse = $this->actingAs($admin)->get(route('admin.provinces.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Jawa Timur');
        $indexResponse->assertSee('Jawa Tengah');
        $indexResponse->assertSee('Jawa Barat');

        $updateResponse = $this->actingAs($admin)->put(route('admin.provinces.update', $jateng), [
            'name' => 'Jawa Tengah',
            'is_active' => 1,
        ]);

        $updateResponse->assertRedirect(route('admin.provinces.index'));
        $updateResponse->assertSessionHasNoErrors();
    }
}
