<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);
    }

    public function test_admin_dapat_login_dan_masuk_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@stmikharmapalariau.ac.id',
            'password' => 'sipadu123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_pimpinan_dapat_login_dan_masuk_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'pimpinan@stmikharmapalariau.ac.id',
            'password' => 'sipadu123',
        ]);

        $this->assertAuthenticated();
        $this->assertSame(User::ROLE_PIMPINAN, auth()->user()->role);
        $response->assertRedirect(route('pimpinan.dashboard'));
        $this->get(route('pimpinan.dashboard'))->assertOk();
    }

    public function test_password_salah_tidak_meloloskan_login(): void
    {
        $this->post('/login', [
            'email' => 'admin@stmikharmapalariau.ac.id',
            'password' => 'password-salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_halaman_terproteksi_mengalihkan_tamu_ke_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_pengguna_dapat_logout(): void
    {
        $user = User::where('email', 'admin@stmikharmapalariau.ac.id')->firstOrFail();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
