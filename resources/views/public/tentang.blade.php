@extends('layouts.public')

@section('title', 'Tentang')

@section('content')
    <section class="hero" style="padding:3.5rem 0 4.5rem">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 fade-up">
                    <span class="hero-badge mb-3"><span class="dot"></span> Tentang SIPADU</span>
                    <h1 style="font-size:clamp(1.8rem,3.4vw,2.6rem)">Kanal resmi pengaduan mahasiswa STMIK Dharmapala Riau</h1>
                    <p class="lead mb-0">
                        SIPADU dikembangkan sebagai upaya kampus membuka ruang partisipasi mahasiswa dalam
                        perbaikan layanan akademik dan fasilitas kampus secara terukur, aman, dan akuntabel.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7">
                    <span class="eyebrow">Latar Belakang</span>
                    <h2 class="h3 mt-2 mb-3">Mengapa SIPADU dibuat?</h2>
                    <p class="text-muted-2">
                        Sebelumnya, aspirasi mahasiswa disampaikan melalui berbagai kanal yang tersebar — pesan
                        pribadi, media sosial, hingga penyampaian langsung. Cara tersebut menyulitkan kampus
                        memantau tindak lanjut dan menyulitkan mahasiswa mengetahui status laporannya.
                    </p>
                    <p class="text-muted-2">
                        SIPADU menyatukan seluruh proses tersebut: penerimaan laporan, verifikasi, penanganan,
                        tanggapan resmi, hingga penilaian kepuasan pelapor. Semua tercatat dalam satu sistem
                        dengan jejak audit yang jelas.
                    </p>

                    <div class="row g-3 mt-4">
                        <div class="col-sm-6">
                            <div class="card-soft p-3 h-100">
                                <div class="d-flex gap-2 align-items-start">
                                    <i class="bi bi-bullseye text-gold fs-5"></i>
                                    <div>
                                        <div class="fw-600" style="font-size:.9rem">Tujuan</div>
                                        <p class="text-muted-2 mb-0" style="font-size:.82rem">Memastikan setiap aspirasi mahasiswa mendapat tindak lanjut yang terukur.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card-soft p-3 h-100">
                                <div class="d-flex gap-2 align-items-start">
                                    <i class="bi bi-diagram-3 text-gold fs-5"></i>
                                    <div>
                                        <div class="fw-600" style="font-size:.9rem">Prinsip</div>
                                        <p class="text-muted-2 mb-0" style="font-size:.82rem">Mudah diakses, aman, transparan, dan menghormati privasi pelapor.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="panel p-4">
                        <h3 class="h6 mb-3">SIPADU dalam angka</h3>
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between align-items-center pb-3" style="border-bottom:1px solid #eef2f8">
                                <span class="text-muted-2" style="font-size:.86rem">Total pengaduan</span>
                                <span class="fw-bold text-navy">{{ number_format($statistik['total']) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pb-3" style="border-bottom:1px solid #eef2f8">
                                <span class="text-muted-2" style="font-size:.86rem">Pengaduan selesai</span>
                                <span class="fw-bold text-navy">{{ number_format($statistik['selesai']) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pb-3" style="border-bottom:1px solid #eef2f8">
                                <span class="text-muted-2" style="font-size:.86rem">Tingkat penyelesaian</span>
                                <span class="fw-bold text-navy">{{ $statistik['persentase'] }}%</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pb-3" style="border-bottom:1px solid #eef2f8">
                                <span class="text-muted-2" style="font-size:.86rem">Pengaduan bulan ini</span>
                                <span class="fw-bold text-navy">{{ number_format($statistik['bulan_ini']) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted-2" style="font-size:.86rem">Kategori aktif</span>
                                <span class="fw-bold text-navy">{{ $statistik['kategori'] }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 mt-3" style="background:#f7f9fd;border:1px dashed #d8e0ee;border-radius:14px">
                        <div class="d-flex gap-2">
                            <i class="bi bi-shield-lock text-navy"></i>
                            <div style="font-size:.8rem;color:#475569">
                                <strong class="d-block text-navy">Komitmen privasi</strong>
                                Identitas pelapor pengaduan anonim tidak ditampilkan kepada admin maupun pimpinan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-soft">
        <div class="container">
            <div class="section-head mb-5">
                <span class="eyebrow">Peran Pengguna</span>
                <h2 class="h3 mt-2 mb-2">Satu sistem, tiga peran yang saling terhubung</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-soft p-4">
                        <span class="icon-circle mb-3"><i class="bi bi-mortarboard"></i></span>
                        <h3 class="h6">Mahasiswa</h3>
                        <p class="text-muted-2 mb-0" style="font-size:.86rem">
                            Melapor tanpa perlu membuat akun, mengirim pengaduan dengan lampiran, memantau
                            status lewat nomor tiket, membaca tanggapan, dan memberi penilaian kepuasan
                            setelah pengaduan dinyatakan selesai.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-soft p-4">
                        <span class="icon-circle gold mb-3"><i class="bi bi-shield-check"></i></span>
                        <h3 class="h6">Admin</h3>
                        <p class="text-muted-2 mb-0" style="font-size:.86rem">
                            Memverifikasi laporan, mengelola kategori, memberi tanggapan, mengubah status,
                            serta menyusun laporan.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-soft p-4">
                        <span class="icon-circle mb-3"><i class="bi bi-bar-chart-line"></i></span>
                        <h3 class="h6">Pimpinan Kampus</h3>
                        <p class="text-muted-2 mb-0" style="font-size:.86rem">
                            Memantau statistik, tren, kategori terbanyak, dan kinerja penanganan, serta
                            mengunduh laporan resmi dalam format PDF atau Excel.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
