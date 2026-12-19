<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Sepuluh kategori resmi pengaduan STMIK Dharmapala Riau.
     */
    public function run(): void
    {
        $categories = [
            ['nama' => 'Pelayanan Akademik', 'ikon' => 'bi-mortarboard', 'deskripsi' => 'Proses perkuliahan, KRS, nilai, jadwal, dan layanan akademik lainnya.'],
            ['nama' => 'Dosen dan Tenaga Kependidikan', 'ikon' => 'bi-person-badge', 'deskripsi' => 'Kinerja, kedisiplinan, dan pelayanan dosen maupun staf kampus.'],
            ['nama' => 'Fasilitas Kampus', 'ikon' => 'bi-building', 'deskripsi' => 'Ruang kelas, laboratorium, perpustakaan, dan sarana prasarana kampus.'],
            ['nama' => 'Keuangan dan Administrasi', 'ikon' => 'bi-cash-coin', 'deskripsi' => 'Biaya kuliah, pembayaran, beasiswa, dan layanan administrasi.'],
            ['nama' => 'Lingkungan Kampus', 'ikon' => 'bi-tree', 'deskripsi' => 'Kebersihan, keamanan, parkir, dan kenyamanan lingkungan kampus.'],
            ['nama' => 'Organisasi dan Kemahasiswaan', 'ikon' => 'bi-people', 'deskripsi' => 'Kegiatan organisasi, BEM, HMJ, UKM, dan kegiatan kemahasiswaan.'],
            ['nama' => 'Sistem Informasi dan Teknologi', 'ikon' => 'bi-pc-display', 'deskripsi' => 'SIAKAD, jaringan internet, akun kampus, dan layanan TI.'],
            ['nama' => 'Kekerasan, Perundungan, dan Diskriminasi', 'ikon' => 'bi-shield-exclamation', 'deskripsi' => 'Laporan perundungan, kekerasan, pelecehan, dan diskriminasi.'],
            ['nama' => 'Kritik dan Saran', 'ikon' => 'bi-chat-square-text', 'deskripsi' => 'Masukan konstruktif untuk perbaikan layanan dan kebijakan kampus.'],
            ['nama' => 'Lainnya', 'ikon' => 'bi-three-dots', 'deskripsi' => 'Pengaduan yang tidak termasuk kategori di atas.'],
        ];

        foreach ($categories as $index => $category) {
            Category::updateOrCreate(
                ['nama' => $category['nama']],
                [
                    'slug' => str($category['nama'])->slug()->value(),
                    'deskripsi' => $category['deskripsi'],
                    'ikon' => $category['ikon'],
                    'is_active' => true,
                    'urutan' => $index + 1,
                ],
            );
        }
    }
}
