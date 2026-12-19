<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ComplaintSeeder extends Seeder
{
    /**
     * Data contoh realistis agar dashboard, grafik, dan laporan dapat diuji.
     * Semua data tetap tersimpan di database dan dapat dikelola melalui aplikasi.
     */
    public function run(): void
    {
        if (Complaint::exists()) {
            $this->command->warn('Data pengaduan sudah ada, seeder dilewati.');

            return;
        }

        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $categories = Category::all()->keyBy('nama');

        if (! $admin || $categories->isEmpty()) {
            $this->command->warn('Jalankan CategorySeeder dan UserSeeder terlebih dahulu.');

            return;
        }

        // Pengaduan contoh dikirim tanpa akun, sesuai alur pelaporan publik.
        $reporters = [
            ['nama' => 'Rizky Ananda', 'nim' => '2023010001', 'email' => 'rizky.ananda@stmikharmapalariau.ac.id'],
            ['nama' => 'Siti Nurhaliza', 'nim' => '2023010002', 'email' => 'siti.nurhaliza@stmikharmapalariau.ac.id'],
            ['nama' => 'Budi Santoso', 'nim' => '2022010003', 'email' => 'budi.santoso@stmikharmapalariau.ac.id'],
            ['nama' => 'Maria Simanjuntak', 'nim' => '2022010004', 'email' => 'maria.simanjuntak@stmikharmapalariau.ac.id'],
            ['nama' => 'Andi Prasetyo', 'nim' => '2024010005', 'email' => 'andi.prasetyo@stmikharmapalariau.ac.id'],
            ['nama' => 'Dewi Lestari', 'nim' => '2024010006', 'email' => 'dewi.lestari@stmikharmapalariau.ac.id'],
            ['nama' => 'Fajar Ramadhan', 'nim' => '2023010007', 'email' => 'fajar.ramadhan@stmikharmapalariau.ac.id'],
            ['nama' => 'Putri Maharani', 'nim' => '2022010008', 'email' => 'putri.maharani@stmikharmapalariau.ac.id'],
        ];

        $templates = [
            ['AC di Ruang 302 tidak berfungsi', 'Fasilitas Kampus', 'Ruang 207', 'AC di ruang 302 sudah tidak dingin sejak dua minggu terakhir. Kondisi ini membuat proses perkuliahan sore menjadi tidak nyaman, terutama saat mata kuliah pemrograman yang berlangsung tiga jam. Sudah dilaporkan ke petugas gedung namun belum ada perbaikan.'],
            ['Nilai mata kuliah belum muncul di SIAKAD', 'Pelayanan Akademik', 'Lokasi lain (jelaskan pada deskripsi)', 'Nilai mata kuliah Basis Data semester lalu belum muncul di SIAKAD padahal dosen menyatakan sudah menginput. Hal ini menghambat pengisian KRS semester ini karena status mata kuliah masih belum tuntas.'],
            ['Jaringan WiFi lantai 3 sering terputus', 'Sistem Informasi dan Teknologi', 'Ruang 106', 'Koneksi WiFi di lantai 3 sering terputus terutama pada jam 10.00-12.00. Saat praktikum, mahasiswa kesulitan mengakses materi daring dan repository tugas. Mohon dilakukan pengecekan kapasitas bandwidth.'],
            ['Dosen tidak hadir tanpa pemberitahuan', 'Dosen dan Tenaga Kependidikan', 'Ruang 208', 'Dosen mata kuliah Jaringan Komputer tidak hadir selama dua pertemuan berturut-turut tanpa informasi kepada mahasiswa. Kami berharap ada kejelasan jadwal pengganti agar materi tidak tertinggal.'],
            ['Kebersihan kantin kampus kurang terjaga', 'Lingkungan Kampus', 'Lokasi lain (jelaskan pada deskripsi)', 'Area kantin banyak sampah berserakan dan tempat sampah sudah penuh sejak pagi. Mohon penambahan tempat sampah dan jadwal pengangkutan yang lebih rutin.'],
            ['Biaya praktikum tidak sesuai informasi awal', 'Keuangan dan Administrasi', 'Lokasi lain (jelaskan pada deskripsi)', 'Biaya praktikum yang ditagihkan berbeda dengan informasi saat registrasi. Kami mohon penjelasan rincian komponen biaya agar tidak terjadi kesalahpahaman.'],
            ['Perpustakaan kekurangan buku referensi', 'Fasilitas Kampus', 'Perpustakaan', 'Buku referensi untuk mata kuliah Kecerdasan Buatan hanya tersedia dua eksemplar. Mohon pengadaan tambahan mengingat jumlah mahasiswa yang mengambil mata kuliah tersebut cukup banyak.'],
            ['Parkir motor tidak tertata dan rawan', 'Lingkungan Kampus', 'Lokasi lain (jelaskan pada deskripsi)', 'Area parkir belakang tidak memiliki petugas dan penerangan yang memadai. Beberapa mahasiswa melaporkan kehilangan helm. Mohon penambahan petugas dan CCTV.'],
            ['Kegiatan UKM minim dukungan dana', 'Organisasi dan Kemahasiswaan', 'Lokasi lain (jelaskan pada deskripsi)', 'Kegiatan UKM yang akan mengikuti lomba tingkat provinsi belum mendapat dukungan dana dan surat izin. Kami mohon arahan prosedur pengajuan yang benar.'],
            ['Perundungan verbal di grup kelas', 'Kekerasan, Perundungan, dan Diskriminasi', 'Lokasi lain (jelaskan pada deskripsi)', 'Terjadi perundungan verbal terhadap salah satu mahasiswa di grup kelas daring. Kami berharap kampus menindaklanjuti secara hati-hati dan melindungi korban.'],
            ['Saran penambahan jam konsultasi akademik', 'Kritik dan Saran', 'Lokasi lain (jelaskan pada deskripsi)', 'Sebaiknya program studi menambah jadwal konsultasi akademik di luar jam kerja agar mahasiswa yang kuliah sambil bekerja tetap dapat berkonsultasi.'],
            ['Proyektor di Lab 2 menampilkan warna tidak normal', 'Fasilitas Kampus', 'Ruang Lab Komputer', 'Proyektor menampilkan warna kekuningan sehingga materi presentasi sulit dibaca. Sudah dicoba ganti kabel namun masalah tetap terjadi.'],
            ['Pengisian KRS terkunci tanpa alasan jelas', 'Pelayanan Akademik', 'Lokasi lain (jelaskan pada deskripsi)', 'Akun KRS saya terkunci sehingga tidak dapat mengisi mata kuliah semester ini. Mohon dibantu dibuka kembali karena masa pengisian tinggal dua hari.'],
            ['Staf administrasi kurang informatif', 'Dosen dan Tenaga Kependidikan', 'Lokasi lain (jelaskan pada deskripsi)', 'Saat mengurus surat keterangan aktif kuliah, informasi yang diberikan berbeda antara loket dan bagian lain. Mohon standarisasi prosedur layanan.'],
            ['Toilet gedung C rusak sejak lama', 'Lingkungan Kampus', 'Ruang 208', 'Keran air dan pintu toilet gedung C lantai 1 rusak sejak awal semester. Mohon segera diperbaiki karena mengganggu kenyamanan.'],
            ['Portal SIAKAD lambat saat jam sibuk', 'Sistem Informasi dan Teknologi', 'Lokasi lain (jelaskan pada deskripsi)', 'Portal SIAKAD sangat lambat ketika diakses bersamaan pada jam pengisian KRS. Halaman sering gagal dimuat sehingga data harus diisi berulang.'],
            ['Beasiswa belum dicairkan', 'Keuangan dan Administrasi', 'Lokasi lain (jelaskan pada deskripsi)', 'Beasiswa prestasi semester lalu belum dicairkan meskipun berkas dinyatakan lengkap. Mohon informasi jadwal pencairan terbaru.'],
            ['Jadwal kuliah bentrok antar mata kuliah', 'Pelayanan Akademik', 'Ruang 207', 'Dua mata kuliah wajib memiliki jadwal yang bertabrakan pada hari yang sama. Mohon penyesuaian jadwal agar tidak merugikan mahasiswa.'],
            ['Keamanan gerbang kampus perlu diperketat', 'Lingkungan Kampus', 'Lokasi lain (jelaskan pada deskripsi)', 'Petugas keamanan sering tidak berada di pos saat jam pulang. Mohon penambahan personel agar keamanan kampus lebih terjamin.'],
            ['Lampu penerangan jalan kampus mati', 'Lingkungan Kampus', 'Lokasi lain (jelaskan pada deskripsi)', 'Lampu penerangan di jalan depan Gedung D mati sehingga area menjadi gelap pada malam hari. Sangat berbahaya bagi mahasiswa kelas malam.'],
            ['Materi perkuliahan tidak diunggah', 'Pelayanan Akademik', 'Lokasi lain (jelaskan pada deskripsi)', 'Materi dan tugas tidak diunggah ke e-learning sehingga mahasiswa kesulitan mengikuti pembelajaran mandiri.'],
            ['Laboratorium komputer kurang spesifikasi', 'Fasilitas Kampus', 'Ruang Lab Komputer', 'Komputer di Lab 1 tidak mampu menjalankan aplikasi desain yang dibutuhkan untuk praktikum. Mohon peningkatan spesifikasi perangkat.'],
            ['Kritik terhadap pelayanan bimbingan skripsi', 'Kritik dan Saran', 'Lokasi lain (jelaskan pada deskripsi)', 'Proses bimbingan skripsi kurang terjadwal sehingga mahasiswa sulit mendapatkan waktu bimbingan yang konsisten. Mohon dibuat jadwal bimbingan resmi.'],
            ['Kantin tidak menyediakan pilihan makanan sehat', 'Kritik dan Saran', 'Lokasi lain (jelaskan pada deskripsi)', 'Pilihan menu kantin didominasi makanan berminyak. Mohon ditambah pilihan makanan sehat dengan harga terjangkau.'],
            ['Data mahasiswa salah pada KTM', 'Keuangan dan Administrasi', 'Lokasi lain (jelaskan pada deskripsi)', 'Nama pada KTM tercetak salah dan perlu diperbaiki. Sudah mengajukan perbaikan namun belum ada kepastian waktu penyelesaian.'],
            ['Interaksi dosen di kelas kurang komunikatif', 'Dosen dan Tenaga Kependidikan', 'Ruang 106', 'Metode penyampaian materi sangat cepat dan sulit dipahami. Mohon dosen memberikan kesempatan tanya jawab di akhir sesi.'],
            ['Kegiatan orientasi mahasiswa baru terlalu padat', 'Organisasi dan Kemahasiswaan', 'Lokasi lain (jelaskan pada deskripsi)', 'Jadwal orientasi sangat padat hingga larut sore dan mengganggu kegiatan lain. Mohon dipertimbangkan ulang durasinya.'],
            ['Kebocoran atap ruang baca', 'Fasilitas Kampus', 'Perpustakaan', 'Saat hujan, air merembes dari atap ruang baca sehingga meja dan buku menjadi basah. Mohon perbaikan struktur atap.'],
        ];

        $statusPlan = array_merge(
            array_fill(0, 12, Complaint::STATUS_SELESAI),
            array_fill(0, 5, Complaint::STATUS_DIPROSES),
            array_fill(0, 3, Complaint::STATUS_DITINJAU),
            array_fill(0, 5, Complaint::STATUS_MENUNGGU),
            array_fill(0, 3, Complaint::STATUS_DITOLAK),
        );

        mt_srand(20251118);
        shuffle($statusPlan);

        foreach ($templates as $index => $template) {
            [$judul, $kategoriNama, $lokasi, $deskripsi] = $template;

            $category = $categories[$kategoriNama] ?? $categories->first();
            $reporter = $reporters[array_rand($reporters)];
            $status = $statusPlan[$index] ?? Complaint::STATUS_MENUNGGU;

            $createdAt = Carbon::now()
                ->subDays(mt_rand(3, 165))
                ->setTime(mt_rand(8, 16), mt_rand(0, 59));

            $complaint = new Complaint([
                'ticket_number' => 'PGD-'.$createdAt->format('ymd').'-'.strtoupper(substr(md5($judul.$index), 0, 4)),
                'user_id' => null,
                'reporter_name' => $reporter['nama'],
                'reporter_nim' => $reporter['nim'],
                'reporter_email' => $reporter['email'],
                'category_id' => $category->id,
                'judul' => $judul,
                'lokasi' => $lokasi,
                'tanggal_kejadian' => $createdAt->copy()->subDays(mt_rand(0, 5))->toDateString(),
                'deskripsi' => $deskripsi,
                'is_anonymous' => $kategoriNama === 'Kekerasan, Perundungan, dan Diskriminasi' || mt_rand(1, 100) <= 12,
                'status' => $status,
            ]);

            $complaint->created_at = $createdAt;
            $complaint->updated_at = $createdAt;
            $complaint->save();

            $complaint->histories()->create([
                'user_id' => null,
                'status_from' => null,
                'status_to' => Complaint::STATUS_MENUNGGU,
                'catatan' => 'Pengaduan dikirim tanpa akun.',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $cursor = $createdAt->copy();

            if ($status !== Complaint::STATUS_MENUNGGU) {
                $cursor = $cursor->copy()->addHours(mt_rand(6, 40));
                $complaint->forceFill([
                    'verified_by' => $admin->id,
                    'verified_at' => $cursor,
                    'handled_by' => $admin->id,
                ])->save();

                $complaint->histories()->create([
                    'user_id' => $admin->id,
                    'status_from' => Complaint::STATUS_MENUNGGU,
                    'status_to' => $status === Complaint::STATUS_DITOLAK ? Complaint::STATUS_DITOLAK : Complaint::STATUS_DITINJAU,
                    'catatan' => $status === Complaint::STATUS_DITOLAK
                        ? 'Pengaduan tidak memenuhi ketentuan karena informasi yang disampaikan tidak dapat diverifikasi.'
                        : 'Pengaduan diverifikasi dan diteruskan ke unit terkait.',
                    'created_at' => $cursor,
                    'updated_at' => $cursor,
                ]);

                $complaint->responses()->create([
                    'user_id' => $admin->id,
                    'pesan' => $status === Complaint::STATUS_DITOLAK
                        ? 'Terima kasih atas laporannya. Mohon maaf, pengaduan ini belum dapat diproses karena informasi pendukung belum memadai.'
                        : 'Terima kasih atas laporan Anda. Laporan telah kami terima dan sedang kami koordinasikan dengan unit terkait.',
                    'created_at' => $cursor,
                    'updated_at' => $cursor,
                ]);
            }

            if (in_array($status, [Complaint::STATUS_DIPROSES, Complaint::STATUS_SELESAI], true)) {
                $cursor = $cursor->copy()->addDays(mt_rand(1, 3));

                $complaint->histories()->create([
                    'user_id' => $admin->id,
                    'status_from' => Complaint::STATUS_DITINJAU,
                    'status_to' => Complaint::STATUS_DIPROSES,
                    'catatan' => 'Tindak lanjut teknis sedang dilakukan oleh unit terkait.',
                    'created_at' => $cursor,
                    'updated_at' => $cursor,
                ]);

                $complaint->responses()->create([
                    'user_id' => $admin->id,
                    'pesan' => 'Perbaikan sedang dijadwalkan. Kami akan menginformasikan perkembangan lebih lanjut melalui sistem ini.',
                    'created_at' => $cursor,
                    'updated_at' => $cursor,
                ]);
            }

            if ($status === Complaint::STATUS_SELESAI) {
                $selesaiAt = $cursor->copy()->addDays(mt_rand(2, 12));

                if ($selesaiAt->greaterThan(Carbon::now())) {
                    $selesaiAt = Carbon::now()->subHours(3);
                }

                $complaint->forceFill([
                    'status' => Complaint::STATUS_SELESAI,
                    'selesai_at' => $selesaiAt,
                    'alasan_penolakan' => null,
                ])->save();

                $complaint->histories()->create([
                    'user_id' => $admin->id,
                    'status_from' => Complaint::STATUS_DIPROSES,
                    'status_to' => Complaint::STATUS_SELESAI,
                    'catatan' => 'Perbaikan telah diselesaikan dan diverifikasi oleh unit terkait.',
                    'created_at' => $selesaiAt,
                    'updated_at' => $selesaiAt,
                ]);

                $complaint->responses()->create([
                    'user_id' => $admin->id,
                    'pesan' => 'Pengaduan telah selesai ditangani. Terima kasih atas kesabaran dan partisipasi Anda dalam perbaikan layanan kampus.',
                    'created_at' => $selesaiAt,
                    'updated_at' => $selesaiAt,
                ]);
            }

            if ($status === Complaint::STATUS_DITOLAK) {
                $complaint->forceFill([
                    'alasan_penolakan' => 'Informasi pada pengaduan tidak dapat diverifikasi dan tidak dilengkapi bukti pendukung.',
                ])->save();
            }
        }

        $this->command->info('Seeder pengaduan selesai: '.Complaint::count().' pengaduan dibuat.');
    }
}
