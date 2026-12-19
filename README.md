# SIPADU — Sistem Informasi Pengaduan Mahasiswa STMIK Dharmapala Riau

Platform resmi pengaduan mahasiswa STMIK Dharmapala Riau untuk menyampaikan aspirasi, kritik, saran,
keluhan, dan laporan terkait lingkungan akademik maupun fasilitas kampus secara daring, aman,
dan transparan.

Dibangun dengan **Laravel 12**, **MySQL/MariaDB**, **Bootstrap 5**, **Bootstrap Icons**, dan **Chart.js**.

---

## 1. Fitur Utama

### Halaman publik
| Halaman | Keterangan |
|---|---|
| **Beranda** | Hero "Suara Mahasiswa, Perubahan untuk Kampus", statistik live dari database, kategori, alur, grafik tren |
| **Tentang** | Latar belakang, tujuan, prinsip, ringkasan angka layanan |
| **Alur Pengaduan** | Enam tahap penanganan + arti setiap status + tips penulisan laporan |
| **Statistik** | Grafik tren 6 bulan, distribusi status (donut), rekapitulasi per kategori |
| **Kontak** | Alamat, kanal layanan, jam operasional, FAQ |
| **Lapor Tanpa Akun** | Formulir pengaduan publik tanpa registrasi; pelapor cukup menyimpan nomor tiket + email |
| **Lacak Pengaduan** | Pelacakan tiket publik dengan verifikasi nomor tiket + email, termasuk penilaian kepuasan setelah selesai |

### Pelaporan tanpa akun (publik)
- Halaman `/lapor` dapat diakses siapa saja tanpa membuat akun.
- Isian: data pengaduan (judul, kategori, lokasi, tanggal, deskripsi, maks. 3 lampiran),
  pilihan identitas **dengan identitas** (nama wajib) atau **anonim** (nama tidak wajib), NIM opsional,
  serta email untuk pelacakan.
- Setelah terkirim, pelapor langsung diarahkan ke halaman hasil dengan nomor tiket,
  dan dapat membuka kembali laporan melalui `/lacak` dengan nomor tiket + email yang sama.
- Pengaduan tanpa akun masuk ke antrean admin yang sama (`Menunggu Verifikasi`) dan tidak
  mengirim notifikasi in-app (karena tidak ada akun), tetapi tanggapan admin terlihat di halaman pelacakan.

### Pelapor (tanpa akun)
- Tidak ada registrasi maupun akun mahasiswa: pelapor langsung melapor lewat `/lapor`.
- Kirim pengaduan: kategori, lokasi, tanggal kejadian, deskripsi, hingga 3 lampiran
  (JPG/PNG/WEBP/PDF/DOC/DOCX, maks. 4 MB per berkas).
- Pilihan identitas: **dengan identitas** atau **anonim**.
- Nomor tiket unik (`PGD-YYMMDD-XXXX`) otomatis.
- Membuka kembali laporan lewat `/lacak` dengan nomor tiket + email pelapor: lampiran,
  riwayat status, dan tanggapan admin.
- Penilaian kepuasan 1–5 bintang + komentar lewat halaman hasil pelacakan setelah pengaduan
  **Selesai** (hanya untuk tiket yang sudah terverifikasi pada sesi tersebut).

### Admin
- Dashboard statistik: total, menunggu verifikasi, dalam penanganan, tingkat penyelesaian,
  grafik kategori, grafik status, aktivitas terbaru.
- Daftar pengaduan dengan filter **tanggal, kategori, status** dan **pencarian** (tiket, judul, lokasi, NIM, nama).
- Detail pengaduan: verifikasi, ubah status, tanggapan (publik atau catatan internal), akses lampiran.
- Tolak pengaduan **wajib disertai alasan**.
- CRUD kategori pengaduan (nama, deskripsi, ikon, urutan, aktif/nonaktif).
- Laporan: rekap + ekspor **PDF** dan **Excel (.xlsx)** sesuai filter.
- Log aktivitas admin (audit trail).

### Pimpinan kampus
- Dashboard statistik: total, persentase penyelesaian, rata-rata hari, kepuasan pelapor.
- Grafik tren pengaduan vs penyelesaian, distribusi status, kategori terbanyak.
- Tabel kinerja penanganan per kategori (masuk, selesai, berjalan, rata-rata hari, rasio).
- Daftar pengaduan selesai terbaru & penilaian terbaru.
- Laporan lengkap + unduh **PDF** / **Excel** dengan filter periode, status, kategori.

---

## 2. Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend | Laravel 12 (PHP ≥ 8.2), arsitektur MVC + Service Layer |
| Database | MySQL 8 / MariaDB 10.4 (utf8mb4) |
| Frontend | Blade, HTML5, CSS3, JavaScript, Bootstrap 5.3, Bootstrap Icons 1.11 |
| Grafik | Chart.js 4 |
| PDF | barryvdh/laravel-dompdf |
| Excel | Writer XLSX internal berbasis `ZipArchive` (tanpa dependensi tambahan) |

---

## 3. Kebutuhan Sistem

- PHP **8.2+** dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`, `intl`, `curl`
- Composer 2
- MySQL 8 atau MariaDB 10.4+
- Browser modern (Chrome/Edge/Firefox)

---

## 4. Instalasi

```bash
# 1. Dependensi
composer install

# 2. Konfigurasi environment
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

# 3. Sesuaikan kredensial database pada .env
#    DB_DATABASE=sipadu_db
#    DB_USERNAME=root
#    DB_PASSWORD=

# 4. Buat database (contoh via MySQL CLI)
mysql -u root -e "CREATE DATABASE sipadu_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Migrasi + data awal (kategori, akun petugas, contoh pengaduan)
php artisan migrate:fresh --seed

# 6. Jalankan
php artisan serve
```

Aplikasi berjalan di **http://127.0.0.1:8000**.

### Menjalankan permanen lewat XAMPP (tanpa `artisan serve`)

Proyek ini sudah disiapkan agar bisa dibuka sendiri kapan saja lewat Apache XAMPP:

1. Buka **XAMPP Control Panel**, klik **Start** pada **Apache** dan **MySQL**.
2. Buka browser ke **http://localhost/sipadu**.

Konfigurasi yang dipakai (sudah terpasang di komputer ini):

- `C:\xampp\apache\conf\extra\sipadu.conf` — memetakan `http://localhost/sipadu` ke folder
  `public/` dan menjalankan berkas PHP-nya dengan PHP 8.4 portabel proyek (`.devtools/php`)
  melalui CGI, karena PHP bawaan XAMPP adalah 8.0 (Laravel 12 butuh ≥ 8.2).
- `httpd.conf` — satu baris `Include "conf/extra/sipadu.conf"` di akhir berkas.
- `httpd-xampp.conf` — baris `SetEnv PHPRC` dinonaktifkan agar SIPADU memakai `php.ini` proyek;
  cadangan aslinya ada di `httpd-xampp.conf.bak-sipadu`. PHP 8.0 untuk `htdocs` dan phpMyAdmin
  tetap berjalan seperti biasa (diatur oleh `PHPINIDir`).
- `.devtools/cgi-prepend.php` — menyesuaikan `SCRIPT_NAME`/`SCRIPT_FILENAME` saat PHP berjalan
  sebagai CGI agar Laravel menghitung base URL `/sipadu` dengan benar.
- `.env` — `APP_URL=http://localhost/sipadu`.

Catatan: konfigurasi di atas memakai jalur absolut folder proyek. Bila folder proyek dipindahkan
atau diganti namanya, sesuaikan jalur di `sipadu.conf` dan `.devtools/cgi-prepend.php`.

Jika ingin tetap memakai cara lama (`php artisan serve`), perintahnya tetap berfungsi seperti
di bawah ini; URL yang dihasilkan mengikuti host yang dipakai saat membuka browser.

> Aset frontend (Bootstrap, Bootstrap Icons, Chart.js, Google Fonts) disimpan lokal di
> `public/vendor/`, sehingga tidak diperlukan `npm install`/`npm run build` dan tampilan tetap
> tampil walau tanpa koneksi internet.

### Akun petugas (hasil seeder)

Semua akun memakai domain email kampus **`stmikharmapalariau.ac.id`**.

| Peran | Email |
|---|---|
| Administrator | `admin@stmikharmapalariau.ac.id` |
| Pimpinan Kampus | `pimpinan@stmikharmapalariau.ac.id` |

> Seeder hanya membuat akun **admin** dan **pimpinan**; mahasiswa melapor tanpa akun sehingga
> tidak ada akun mahasiswa sama sekali. Akun dibuat oleh `php artisan migrate --seed`
> (`database/seeders/UserSeeder.php`).
> `.devtools/make-accounts.php` membuat ulang akun admin & pimpinan dengan alamat yang sama.
> Segera ganti password akun petugas sebelum dipakai di lingkungan nyata, dan set `APP_DEBUG=false`.

### Catatan lingkungan pengembangan ini

Folder `.devtools/` berisi PHP 8.4 portabel + Composer yang dipakai untuk menjalankan proyek
tanpa mengubah instalasi PHP di sistem. Folder ini tidak diperlukan bila PHP & Composer sudah
tersedia di `PATH`, dan sudah dikecualikan dari Git. Menjalankan dengan toolchain lokal:

```bash
.devtools/php/php.exe .devtools/composer.phar install
.devtools/php/php.exe artisan migrate:fresh --seed
.devtools/php/php.exe artisan serve --host=127.0.0.1 --port=8000
```

Database yang digunakan: MariaDB dari XAMPP (`C:\xampp\mysql\bin`), database `sipadu_db`.

### Pengujian otomatis

```bash
php artisan test
```

Seluruh test di folder `tests/` memakai database SQLite in-memory (lihat `phpunit.xml`),
sehingga tidak menyentuh database `sipadu_db`. Cakupan saat ini: halaman publik, login/logout,
pengiriman pengaduan tamu tanpa akun, serta penilaian kepuasan melalui halaman lacak.

### Checklist sebelum menyerahkan / deploy

1. Salin `.env.example` menjadi `.env`, lalu `php artisan key:generate`.
   **Jangan pernah menyertakan `.env` asli** saat mengirim proyek — cukup `.env.example`.
2. Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` sesuai alamat server.
3. Sesuaikan kredensial database, lalu jalankan `php artisan migrate --seed`
   (membuat kategori, akun petugas, dan contoh pengaduan).
4. `php artisan storage:link` **tidak diperlukan**: lampiran disimpan pada disk `local`
   (`storage/app/private`) dan diakses melalui route `/lampiran/{id}` yang memeriksa hak akses.
5. Tidak perlu `npm install`/`npm run build` karena aset frontend sudah ada di `public/vendor/`.
6. Pastikan folder `.env`, `.devtools/`, `.freebuff/`, `screenshots/`, `vendor/`, dan
   `node_modules/` tidak ikut dikirim/di-commit (sudah tercantum di `.gitignore`).

---

## 5. Struktur Folder Penting

```
sipadu/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/              # Dashboard, pengaduan, kategori, laporan, log
│   │   │   ├── Auth/               # Login (rate-limited)
│   │   │   ├── Concerns/           # Trait laporan (filter + ekspor) bersama admin & pimpinan
│   │   │   ├── Pimpinan/           # Dashboard statistik & laporan
│   │   │   ├── AttachmentController.php   # Akses lampiran ber-otorisasi (disk privat)
│   │   │   ├── GuestComplaintController.php # Form pelaporan tanpa akun (/lapor)
│   │   │   ├── LandingController.php      # Beranda, tentang, alur, statistik, kontak
│   │   │   ├── NotificationController.php # Notifikasi in-app
│   │   │   ├── RatingController.php       # Penilaian kepuasan dari halaman lacak
│   │   │   └── TrackingController.php     # Pelacakan tiket publik
│   │   ├── Middleware/             # EnsureRole, EnsureAccountActive
│   │   └── Requests/               # Validasi terpusat (FormRequest)
│   ├── Models/                     # User, Mahasiswa, Category, Complaint, dst.
│   ├── Policies/ComplaintPolicy.php
│   ├── Providers/AppServiceProvider.php
│   └── Services/
│       ├── ActivityLogger.php      # Pencatatan audit admin
│       ├── ComplaintService.php    # Alur bisnis pengaduan (transaksional)
│       ├── ReportService.php       # Agregasi statistik & tren
│       └── XlsxExporter.php        # Generator file Excel
├── bootstrap/app.php               # Registrasi middleware & redirect
├── database/
│   ├── migrations/                 # 9 tabel utama + tabel bawaan Laravel
│   └── seeders/                    # Kategori, akun, contoh pengaduan
├── public/
│   ├── css/sipadu.css              # Design system (navy, putih, emas)
│   └── js/sipadu.js                # Sidebar, alert, konfirmasi, counter
├── resources/views/
│   ├── layouts/                    # public, dashboard, auth
│   ├── partials/                   # Navbar, footer, sidebar, flash, badge status
│   ├── public/                     # Beranda, tentang, alur, statistik, kontak, lapor, pelacakan
│   ├── auth/                       # Halaman login
│   ├── admin/                      # Dashboard, pengaduan, kategori, laporan, log
│   ├── pimpinan/                   # Dashboard, laporan
│   ├── notifications/              # Daftar notifikasi
│   └── reports/pdf.blade.php       # Template PDF
└── routes/web.php                  # Seluruh rute publik, auth, dan 2 area dashboard
```

---

## 6. Rancangan Database

| Tabel | Kolom penting | Relasi |
|---|---|---|
| `users` | name, email, password, **role** (`admin`/`pimpinan`), is_active | 1–N `complaints` |
| `mahasiswa` | user_id, nim, nama, program_studi, jenjang, angkatan, no_hp, alamat | N–1 `users` |
| `categories` | nama, slug, deskripsi, ikon, is_active, urutan | 1–N `complaints` |
| `complaints` | ticket_number, **user_id (nullable)**, reporter_name/nim/email, category_id, judul, lokasi, tanggal_kejadian, deskripsi, is_anonymous, status, alasan_penolakan, verified_by/at, handled_by, selesai_at | N–1 `users`, `categories` |
| `complaint_attachments` | complaint_id, file_path, original_name, mime_type, file_size | N–1 `complaints` |
| `complaint_responses` | complaint_id, user_id, pesan, is_internal | N–1 `complaints`, `users` |
| `complaint_status_histories` | complaint_id, user_id, status_from, status_to, catatan | N–1 `complaints`, `users` |
| `ratings` | complaint_id (unik), user_id (nullable, kosong untuk pelapor tamu), nilai (1–5), komentar | 1–1 `complaints` |
| `notifications` | user_id, judul, pesan, url, ikon, read_at | N–1 `users` |
| `activity_logs` | user_id, aksi, deskripsi, subject_type/id, ip_address, user_agent | N–1 `users` |

Status pengaduan: `menunggu_verifikasi` → `sedang_ditinjau` → `diproses` → `selesai`
(dapat berakhir di `ditolak` dengan alasan wajib).

`complaints.user_id` bernilai `NULL` untuk pengaduan yang dikirim tanpa akun; identitas pelapor
tamu disimpan pada `reporter_name`, `reporter_nim`, dan `reporter_email`.

---

## 7. Keamanan yang Diterapkan

- **Autentikasi & otorisasi berbasis peran** melalui middleware `role:` dan `EnsureAccountActive`.
- **Hashing password** (Bcrypt, `password` cast `hashed`).
- **Validasi seluruh input** menggunakan FormRequest (tipe, panjang, tanggal, ukuran & tipe file).
- **Perlindungan CSRF** pada seluruh form (`@csrf`) dan metode HTTP semantik (`@method`).
- **Pembatasan akses data**: halaman lacak hanya membuka pengaduan setelah nomor tiket dan
  email pelapor cocok (`tracked_tickets` pada sesi); penilaian memakai verifikasi sesi yang sama.
- **Lampiran disimpan pada disk privat** (`storage/app/private`) dan disajikan lewat
  `AttachmentController` yang memeriksa peran (admin/pimpinan), kepemilikan pengaduan, atau
  sesi pelacakan tiket yang sudah terverifikasi — tidak ada URL publik yang dapat ditebak.
- **Pengaduan anonim**: nama & NIM tidak ditampilkan kepada admin maupun pimpinan
  (gunakan `pelaporNama()`/`canRevealIdentityTo()`), termasuk pada ekspor laporan.
- **Proteksi SQL Injection** melalui Eloquent/Query Builder dengan parameter terikat.
- **Proteksi XSS**: escaping Blade (`{{ }}`) dan `htmlspecialchars` pada generator XLSX.
- **Rate limiting** login (5 percobaan/5 menit per email+IP), pelacakan tiket (10 percobaan/2 menit),
  dan endpoint statistik JSON.
- **Session regeneration** setelah login dan invalidasi saat logout.
- **Log aktivitas admin** (verifikasi, ubah status, tanggapan, kategori) dengan IP & user agent.
- Header `X-Content-Type-Options: nosniff` pada respons lampiran.

---

## 8. Alur Bisnis Pengaduan

1. Siapa pun mengirim pengaduan melalui `/lapor` tanpa membuat akun → status `Menunggu Verifikasi`,
   riwayat status awal dibuat.
2. Admin memverifikasi → `Sedang Ditinjau`.
3. Admin memberi tanggapan dan mengubah status → `Diproses`.
4. Setelah perbaikan, admin menetapkan `Selesai` → `selesai_at` dicatat, penilaian terbuka.
5. Bila laporan tidak memenuhi ketentuan → `Ditolak` dengan alasan yang wajib diisi.
6. Pelapor membuka `/lacak` dengan nomor tiket + email, lalu memberi penilaian 1–5 bintang;
   data masuk ke statistik kepuasan pimpinan.

Seluruh tahapan tercatat pada `complaint_status_histories` dan dapat dilihat pelapor melalui
halaman lacak.

---

## 9. Pengujian Manual yang Disarankan

1. Buat pengaduan lewat `/lapor` tanpa akun → kirim pengaduan dengan lampiran.
2. Buka `/lapor` tanpa login → kirim pengaduan (coba anonim & dengan identitas) → nomor tiket tampil.
3. Lacak tiket sebagai publik (nomor tiket + email) → cek riwayat status, lampiran, dan tanggapan.
   Coba juga email yang salah → harus ditolak.
4. Login admin → verifikasi → ubah status → kirim tanggapan. Pengaduan tanpa akun harus muncul
   di daftar dengan label “Tanpa akun”.
5. Tolak pengaduan tanpa alasan → validasi harus menolak.
6. Selesaikan pengaduan, buka `/lacak` dengan nomor tiket + email pelapor, lalu beri penilaian
   (hanya saat status Selesai). Coba kirim penilaian tanpa verifikasi tiket → harus 403.
7. Admin: filter pengaduan (tanggal/kategori/status), cari tiket, tambah/ubah kategori.
8. Unduh laporan PDF dan Excel pada admin dan pimpinan.
9. Login pimpinan → cek grafik dan tabel kinerja.
10. Coba akses `/admin` dengan akun pimpinan → harus 403.
11. Buka pengaduan anonim sebagai admin → identitas pelapor harus tetap tersembunyi.
12. Buka lampiran tanpa sesi/login (`/lampiran/{id}`) → harus 403.
