<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('sipadu123');

        User::updateOrCreate(
            ['email' => 'admin@stmikharmapalariau.ac.id'],
            ['name' => 'Administrator SIPADU', 'password' => $password, 'role' => User::ROLE_ADMIN, 'is_active' => true],
        );

        User::updateOrCreate(
            ['email' => 'pimpinan@stmikharmapalariau.ac.id'],
            ['name' => 'Wira Jaya Hartono, S.Pd., M.Pd.', 'password' => $password, 'role' => User::ROLE_PIMPINAN, 'is_active' => true],
        );

        // Mahasiswa tidak memakai akun: pelaporan, pelacakan, dan penilaian dilakukan
        // tanpa login, sehingga sistem hanya membutuhkan akun admin dan pimpinan.
    }
}
