@extends('layouts.public')

@section('title', 'Sistem Informasi Pengaduan Mahasiswa')

@section('content')
    {{-- ================= HERO ================= --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7 fade-up">
                    <span class="hero-badge mb-3"><span class="dot"></span> Portal Resmi STMIK Dharmapala Riau</span>
                    <h1 class="mb-3">Suara Mahasiswa,<br>Perubahan untuk Kampus</h1>
                    <p class="lead mb-4">
                        SIPADU adalah kanal resmi penyampaian aspirasi, kritik, saran, keluhan, dan laporan mahasiswa
                        terkait layanan akademik maupun fasilitas kampus. Setiap laporan tercatat, terlacak, dan
                        ditangani oleh unit terkait secara transparan.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-gold btn-lg">
                                <i class="bi bi-grid-1x2 me-2"></i>Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('public.report.create') }}" class="btn btn-gold btn-lg">
                                <i class="bi bi-pencil-square me-2"></i>Buat Pengaduan
                            </a>
                        @endauth
                        <a href="{{ route('tracking.index') }}" class="btn btn-outline-light-2 btn-lg">
                            <i class="bi bi-search me-2"></i>Lacak Pengaduan
                        </a>
                    </div>

                    <div class="d-flex flex-wrap gap-4" style="font-size:.82rem;color:rgba(255,255,255,.72)">
                        <span><i class="bi bi-shield-check text-gold me-1"></i> Opsi pengaduan anonim</span>
                        <span><i class="bi bi-ticket-perforated text-gold me-1"></i> Nomor tiket unik</span>
                        <span><i class="bi bi-clock-history text-gold me-1"></i> Riwayat status terbuka</span>
                    </div>
                </div>

                <div class="col-lg-5 fade-up delay-2">
                    <div class="hero-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span style="font-size:.72rem;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.6)">Status Layanan</span>
                            <span class="badge-soft badge-success"><i class="bi bi-broadcast"></i> Aktif</span>
                        </div>

                        <div class="ticket mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <div>
                                    <div style="font-size:.68rem;letter-spacing:.12em;text-transform:uppercase;color:#64748b">Contoh Tiket</div>
                                    <div class="fw-bold" style="font-size:1.02rem">PGD-2511-8K2M</div>
                                </div>
                                <span class="badge-soft badge-primary"><i class="bi bi-gear-wide-connected"></i> Diproses</span>
                            </div>
                            <div class="progress mt-3" style="height:6px;border-radius:99px">
                                <div class="progress-bar" style="width:70%;background:#c9a227"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-2" style="font-size:.72rem;color:#64748b">
                                <span>Diterima</span><span>Ditinjau</span><span>Diproses</span><span>Selesai</span>
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <div class="hero-stat">
                                    <div class="val">{{ number_format($statistik['total']) }}</div>
                                    <div class="lbl">Total Pengaduan</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="hero-stat">
                                    <div class="val">{{ number_format($statistik['selesai']) }}</div>
                                    <div class="lbl">Selesai</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="hero-stat">
                                    <div class="val">{{ $statistik['persentase'] }}%</div>
                                    <div class="lbl">Tingkat Penyelesaian</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="hero-stat">
                                    <div class="val">{{ $statistik['rata_hari'] }} <span style="font-size:.7rem;font-weight:500">hari</span></div>
                                    <div class="lbl">Rata-rata Penyelesaian</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= STATISTIK STRIP ================= --}}
    <div class="stats-strip">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="stat-card fade-up">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="value">{{ number_format($statistik['total']) }}</div>
                                <div class="label">Pengaduan Masuk</div>
                            </div>
                            <span class="icon blue"><i class="bi bi-inbox"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card fade-up delay-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="value">{{ number_format($statistik['selesai']) }}</div>
                                <div class="label">Sudah Selesai</div>
                            </div>
                            <span class="icon green"><i class="bi bi-check2-circle"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card fade-up delay-2">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="value">{{ number_format($statistik['diproses']) }}</div>
                                <div class="label">Sedang Ditangani</div>
                            </div>
                            <span class="icon amber"><i class="bi bi-hourglass-split"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card fade-up delay-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="value">{{ $statistik['kategori'] }}</div>
                                <div class="label">Kategori Layanan</div>
                            </div>
                            <span class="icon gold"><i class="bi bi-tags"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= KEUNGGULAN ================= --}}
    <section class="section">
        <div class="container">
            <div class="section-head mb-5">
                <span class="eyebrow">Mengapa SIPADU</span>
                <h2 class="h3 mt-2 mb-2">Pengaduan yang ditangani, bukan sekadar diterima</h2>
                <p class="text-muted-2 mb-0">
                    SIPADU menghubungkan mahasiswa dengan unit pengelola kampus melalui alur yang jelas,
                    tercatat, dan dapat dipantau bersama.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-soft p-4">
                        <span class="icon-circle gold mb-3"><i class="bi bi-shield-lock"></i></span>
                        <h3 class="h6 mb-2">Aman &amp; Terlindungi</h3>
                        <p class="text-muted-2 mb-0" style="font-size:.88rem">
                            Pengaduan anonim tersedia bagi isu sensitif. Identitas pelapor hanya dapat diakses
                            oleh pihak yang berwenang, dan seluruh data dilindungi sistem otorisasi berbasis peran.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-soft p-4">
                        <span class="icon-circle gold mb-3"><i class="bi bi-graph-up-arrow"></i></span>
                        <h3 class="h6 mb-2">Transparan &amp; Terukur</h3>
                        <p class="text-muted-2 mb-0" style="font-size:.88rem">
                            Setiap perubahan status tercatat lengkap dengan waktu dan catatan penanganan,
                            sehingga progres pengaduan dapat dipantau kapan saja.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-soft p-4">
                        <span class="icon-circle gold mb-3"><i class="bi bi-people"></i></span>
                        <h3 class="h6 mb-2">Berkelanjutan</h3>
                        <p class="text-muted-2 mb-0" style="font-size:.88rem">
                            Statistik pengaduan per kategori menjadi bahan evaluasi pimpinan untuk perbaikan
                            layanan akademik dan fasilitas kampus secara berkelanjutan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= KATEGORI ================= --}}
    <section class="section bg-soft">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="eyebrow">Kategori Pengaduan</span>
                    <h2 class="h3 mt-2 mb-1">Pilih kanal yang paling sesuai</h2>
                    <p class="text-muted-2 mb-0">Sepuluh kategori resmi untuk memastikan laporan diteruskan ke unit yang tepat.</p>
                </div>
                <a href="{{ route('public.alur') }}" class="btn btn-outline-navy btn-sm">Pelajari alurnya <i class="bi bi-arrow-right ms-1"></i></a>
            </div>

            <div class="row g-3">
                @foreach ($kategori as $item)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <div class="card-soft p-3 h-100">
                            <div class="d-flex align-items-start gap-3">
                                <span class="icon-circle" style="width:44px;height:44px;font-size:1.05rem;border-radius:12px">
                                    <i class="bi {{ $item->ikon }}"></i>
                                </span>
                                <div>
                                    <div class="fw-600" style="font-size:.9rem;line-height:1.3">{{ $item->nama }}</div>
                                    <div class="text-muted-2" style="font-size:.76rem">
                                        {{ $item->complaints_count }} pengaduan tercatat
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= ALUR ================= --}}
    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5">
                    <span class="eyebrow">Alur Pengaduan</span>
                    <h2 class="h3 mt-2 mb-3">Lima langkah dari laporan menjadi solusi</h2>
                    <p class="text-muted-2">
                        Setiap pengaduan melewati tahapan yang terdokumentasi. Anda dapat memantau posisi
                        pengaduan melalui nomor tiket yang diberikan saat pengiriman.
                    </p>
                    <a href="{{ route('public.alur') }}" class="btn btn-navy mt-2">Detail alur &amp; status <i class="bi bi-arrow-right ms-1"></i></a>

                    <div class="d-flex gap-3 mt-4 p-3" style="background:#f7f9fd;border-radius:14px;border:1px solid #e6eaf2">
                        <i class="bi bi-stopwatch text-gold fs-5"></i>
                        <div style="font-size:.82rem;color:#475569">
                            <strong class="text-navy d-block">Rata-rata penyelesaian {{ $statistik['rata_hari'] }} hari</strong>
                            Berdasarkan pengaduan yang telah selesai ditangani.
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="panel p-4">
                        @php
                            $langkah = [
                                ['Lapor tanpa akun', 'Isi formulir pengaduan langsung, tanpa perlu membuat akun.'],
                                ['Lengkapi laporan', 'Pilih kategori, tulis kronologi, dan lampirkan bukti pendukung bila ada.'],
                                ['Verifikasi admin', 'Admin memeriksa kelengkapan laporan, lalu meneruskannya ke unit terkait.'],
                                ['Penanganan', 'Unit terkait menindaklanjuti dan memberikan tanggapan resmi.'],
                                ['Selesai', 'Status dan tanggapan resmi dapat dipantau lewat nomor tiket Anda.'],
                            ];
                        @endphp

                        @foreach ($langkah as $i => $step)
                            <div class="step">
                                <span class="step-num">{{ $i + 1 }}</span>
                                <h4 class="h6 mb-1">{!! $step[0] !!}</h4>
                                <p class="text-muted-2 mb-0" style="font-size:.86rem">{{ $step[1] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= CHART ================= --}}
    <section class="section bg-soft">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-4">
                    <span class="eyebrow">Statistik Terbuka</span>
                    <h2 class="h3 mt-2 mb-3">Kinerja layanan dalam angka</h2>
                    <p class="text-muted-2">
                        Rekap pengaduan masuk dan yang berhasil diselesaikan dalam enam bulan terakhir.
                        Data diperbarui otomatis dari basis data SIPADU.
                    </p>
                    <div class="d-flex gap-3 mt-4">
                        <div>
                            <div class="h4 mb-0 text-navy">{{ $statistik['bulan_ini'] }}</div>
                            <div class="text-muted-2" style="font-size:.78rem">Masuk bulan ini</div>
                        </div>
                        <div class="vr"></div>
                        <div>
                            <div class="h4 mb-0 text-navy">{{ $statistik['persentase'] }}%</div>
                            <div class="text-muted-2" style="font-size:.78rem">Penyelesaian total</div>
                        </div>
                    </div>
                    <a href="{{ route('public.statistik') }}" class="btn btn-outline-navy btn-sm mt-4">Lihat statistik lengkap</a>
                </div>
                <div class="col-lg-8">
                    <div class="panel p-3 p-md-4">
                        <canvas id="trenHome" height="150"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="section pt-0">
        <div class="container">
            <div class="p-4 p-md-5" style="background:linear-gradient(140deg,#0b1f3a,#16375f);border-radius:24px;position:relative;overflow:hidden">
                <div style="position:absolute;width:320px;height:320px;border-radius:50%;background:rgba(201,162,39,.16);right:-90px;top:-110px"></div>
                <div class="row align-items-center g-4" style="position:relative;z-index:2">
                    <div class="col-lg-8">
                        <span class="hero-badge mb-3"><span class="dot"></span> Layanan Pengaduan Mahasiswa</span>
                        <h2 class="h3 mb-2" style="color:#fff">Punya keluhan atau aspirasi? Sampaikan sekarang.</h2>
                        <p class="mb-0" style="color:rgba(255,255,255,.72)">
                            Satu laporan yang jelas dapat mendorong perbaikan layanan kampus. Prosesnya cepat,
                            aman, dan dapat Anda pantau sampai selesai.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-gold btn-lg">Buka Dashboard</a>
                        @else
                            <a href="{{ route('public.report.create') }}" class="btn btn-gold btn-lg">Mulai Buat Pengaduan</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        var el = document.getElementById('trenHome');
        if (!el || typeof Chart === 'undefined') return;

        var tren = @json($tren);

        new Chart(el, {
            type: 'line',
            data: {
                labels: tren.labels,
                datasets: [
                    {
                        label: 'Pengaduan Masuk',
                        data: tren.masuk,
                        borderColor: '#0b1f3a',
                        backgroundColor: 'rgba(11,31,58,.08)',
                        fill: true,
                        tension: .35,
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointBackgroundColor: '#0b1f3a'
                    },
                    {
                        label: 'Selesai',
                        data: tren.selesai,
                        borderColor: '#c9a227',
                        backgroundColor: 'rgba(201,162,39,.12)',
                        fill: true,
                        tension: .35,
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointBackgroundColor: '#c9a227'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 11 } } } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0, color: '#64748b', font: { size: 11 } }, grid: { color: '#eef2f8' } },
                    x: { ticks: { color: '#64748b', font: { size: 11 } }, grid: { display: false } }
                }
            }
        });
    })();
</script>
@endpush
