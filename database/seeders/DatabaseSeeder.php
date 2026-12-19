<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data awal SIPADU: kategori, akun pengguna, dan contoh pengaduan.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            UserSeeder::class,
            ComplaintSeeder::class,
        ]);
    }
}
