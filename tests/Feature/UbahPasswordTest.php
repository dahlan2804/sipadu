<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UbahPasswordTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);
    }

    private function admin(): User
    {
        return User::where('email', 'admin@stmikharmapalariau.ac.id')->firstOrFail();
    }

    private function pimpinan(): User
    {
        return User::where('email', 'pimpinan@stmikharmapalariau.ac.id')->firstOrFail();
    }

    public function test_admin_dan_pimpinan_dapat_membuka_halaman_ubah_password(): void
    {
        foreach ([$this->admin(), $this->pimpinan()] as $user) {
            $this->actingAs($user)
                ->get(route('password.edit'))
                ->assertOk()
                ->assertSee('Password Lama')
                ->assertSee('Password Baru');
        }
    }

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get(route('password.edit'))->assertRedirect(route('login'));
    }

    public function test_password_dapat_diubah_dengan_password_lama_yang_benar(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->put(route('password.update'), [
            'current_password' => 'sipadu123',
            'password' => 'rahasia-baru-2026',
            'password_confirmation' => 'rahasia-baru-2026',
        ]);

        $response->assertRedirect(route('password.edit'));
        $response->assertSessionHas('success');

        $admin->refresh();
        $this->assertTrue(Hash::check('rahasia-baru-2026', $admin->password));
        $this->assertFalse(Hash::check('sipadu123', $admin->password));

        // Password baru bisa dipakai login, password lama tidak lagi.
        $this->post('/logout');
        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'rahasia-baru-2026',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_pimpinan_dapat_mengubah_password(): void
    {
        $pimpinan = $this->pimpinan();

        $this->actingAs($pimpinan)->put(route('password.update'), [
            'current_password' => 'sipadu123',
            'password' => 'pimpinan-baru-2026',
            'password_confirmation' => 'pimpinan-baru-2026',
        ])->assertRedirect(route('password.edit'));

        $this->assertTrue(Hash::check('pimpinan-baru-2026', $pimpinan->refresh()->password));
    }

    public function test_password_tidak_berubah_jika_password_lama_salah(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('password.update'), [
            'current_password' => 'password-salah',
            'password' => 'rahasia-baru-2026',
            'password_confirmation' => 'rahasia-baru-2026',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('sipadu123', $admin->refresh()->password));
    }

    public function test_konfirmasi_password_harus_cocok(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('password.update'), [
            'current_password' => 'sipadu123',
            'password' => 'rahasia-baru-2026',
            'password_confirmation' => 'beda-karakter',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('sipadu123', $admin->refresh()->password));
    }

    public function test_password_baru_minimal_8_karakter(): void
    {
        $this->actingAs($this->admin())->put(route('password.update'), [
            'current_password' => 'sipadu123',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');
    }

    public function test_password_baru_harus_berbeda_dari_password_lama(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('password.update'), [
            'current_password' => 'sipadu123',
            'password' => 'sipadu123',
            'password_confirmation' => 'sipadu123',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('sipadu123', $admin->refresh()->password));
    }
}
