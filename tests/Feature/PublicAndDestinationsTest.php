<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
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

    public function test_home_page_is_accessible_and_renders_destinations(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('WisataKita');
        $response->assertSee('Bromo');
    }

    public function test_destinations_catalog_page_works_with_filter(): void
    {
        $response = $this->get('/wisata?q=Bromo');

        $response->assertStatus(200);
        $response->assertSee('Bromo');

        $category = Category::where('slug', 'wisata-alam')->first();
        $catResponse = $this->get('/wisata?category=' . $category->slug);
        $catResponse->assertStatus(200);
    }

    public function test_destination_detail_page_is_accessible(): void
    {
        $destination = Destination::where('slug', 'taman-nasional-bromo-tengger-semeru')->first();

        $response = $this->get('/wisata/' . $destination->slug);

        $response->assertStatus(200);
        $response->assertSee($destination->name);
        $response->assertSee('Harga Tiket Masuk');
    }

    public function test_destination_quota_api_endpoint(): void
    {
        $destination = Destination::first();

        $response = $this->getJson("/wisata/{$destination->slug}/kuota?date=" . now()->toDateString());

        $response->assertStatus(200);
        $response->assertJsonStructure(['date', 'daily_quota', 'remaining_quota', 'unit_price']);
    }

    public function test_admin_can_create_and_update_destination(): void
    {
        $admin = User::where('email', 'admin@wisatakita.id')->first();
        $category = Category::first();

        $createResponse = $this->actingAs($admin)->post(route('admin.destinations.store'), [
            'category_id' => $category->id,
            'name' => 'Pantai Parangtritis Baru',
            'location' => 'Bantul, DI Yogyakarta',
            'address' => 'Jl. Parangtritis Km 28',
            'description' => 'Destinasi wisata pantai ikonik dengan pemandangan matahari terbenam yang indah.',
            'facilities_text' => 'Parkir, Toilet, Mushola',
            'ticket_price' => 15000,
            'daily_quota' => 500,
            'opening_hours' => '06:00 - 18:00 WIB',
            'is_active' => 1,
            'is_featured' => 1,
        ]);

        $createResponse->assertRedirect(route('admin.destinations.index'));
        $destination = Destination::where('name', 'Pantai Parangtritis Baru')->firstOrFail();

        $updateResponse = $this->actingAs($admin)->put(route('admin.destinations.update', $destination), [
            'category_id' => $category->id,
            'name' => 'Pantai Parangtritis Indah',
            'location' => 'Bantul, DI Yogyakarta',
            'address' => 'Jl. Parangtritis Km 28, Kretek',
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
        $this->assertEquals('Pantai Parangtritis Indah', $destination->name);
        $this->assertEquals(20000, $destination->ticket_price);
        $this->assertEquals(600, $destination->daily_quota);
        $this->assertFalse($destination->is_featured);
    }
}
