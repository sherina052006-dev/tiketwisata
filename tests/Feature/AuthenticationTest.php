<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke WisataKita');
    }

    public function test_customer_can_register_and_is_redirected_to_pelanggan_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Pengunjung Baru',
            'email' => 'pengunjung.baru@example.com',
            'phone' => '081234567890',
            'password' => 'WisataKita@123',
            'password_confirmation' => 'WisataKita@123',
        ]);

        $response->assertRedirect(route('pelanggan.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'pengunjung.baru@example.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('pelanggan'));
    }

    public function test_registration_fails_if_password_lacks_uppercase_or_symbol(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Pengunjung Salah',
            'email' => 'salah@example.com',
            'phone' => '081234567890',
            'password' => 'password123', // Tanpa huruf kapital dan tanpa simbol
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@wisatakita.id',
            'password' => 'WisataKita@123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@wisatakita.id',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_disabled_user_cannot_login(): void
    {
        $user = User::where('email', 'pelanggan@wisatakita.id')->first();
        $user->update(['is_active' => false]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'pelanggan@wisatakita.id',
            'password' => 'WisataKita@123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::where('email', 'pelanggan@wisatakita.id')->first();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
