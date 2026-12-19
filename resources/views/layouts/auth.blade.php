<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') — SIPADU</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
    <link href="{{ asset('vendor/fonts/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sipadu.css') }}" rel="stylesheet">
</head>
<body>
    <div class="auth-wrap">
        <aside class="auth-aside">
            <a href="{{ route('home') }}" class="brand" style="color:#fff">
                <img src="{{ asset('images/logo-mark.png') }}" alt="SIPADU" class="brand-mark">
                <span class="brand-text">SIPADU<small style="color:rgba(255,255,255,.55)">STMIK Dharmapala</small></span>
            </a>

            <div style="position:relative;z-index:2">
                <span class="hero-badge mb-3"><span class="dot"></span> Kanal Resmi Pengaduan Mahasiswa</span>
                <h2 style="color:#fff;font-size:2rem;line-height:1.25">{{ $slotTitle ?? 'Suara Mahasiswa, Perubahan untuk Kampus' }}</h2>
                <p style="color:rgba(255,255,255,.7);max-width:26rem">
                    Sampaikan aspirasi, kritik, saran, dan laporan Anda. Setiap pengaduan tercatat,
                    terlacak, dan ditangani oleh unit terkait di STMIK Dharmapala Riau.
                </p>

                <div class="d-flex flex-column gap-3 mt-4">
                    <div class="d-flex gap-3 align-items-start">
                        <i class="bi bi-shield-check text-gold fs-5"></i>
                        <div>
                            <div style="color:#fff;font-weight:600;font-size:.9rem">Data &amp; Identitas Terlindungi</div>
                            <div style="color:rgba(255,255,255,.6);font-size:.8rem">Tersedia opsi pengaduan anonim dan akses berbasis peran.</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <i class="bi bi-diagram-3 text-gold fs-5"></i>
                        <div>
                            <div style="color:#fff;font-weight:600;font-size:.9rem">Alur Jelas &amp; Terlacak</div>
                            <div style="color:rgba(255,255,255,.6);font-size:.8rem">Nomor tiket unik dengan riwayat status dan tanggapan.</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <i class="bi bi-clock-history text-gold fs-5"></i>
                        <div>
                            <div style="color:#fff;font-weight:600;font-size:.9rem">Transparan &amp; Akuntabel</div>
                            <div style="color:rgba(255,255,255,.6);font-size:.8rem">Statistik penanganan terbuka untuk seluruh mahasiswa.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="font-size:.78rem;color:rgba(255,255,255,.45);position:relative;z-index:2">
                &copy; {{ date('Y') }} STMIK Dharmapala Riau — Sistem Informasi Pengaduan Mahasiswa
            </div>
        </aside>

        <section class="auth-form-side">
            <div class="auth-card fade-up">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="{{ route('home') }}" class="text-muted-2" style="font-size:.82rem"><i class="bi bi-arrow-left me-1"></i>Kembali ke beranda</a>
                    <span class="badge-soft badge-primary"><i class="bi bi-lock"></i> Area Aman</span>
                </div>

                @include('partials.flash')

                @yield('content')
            </div>
        </section>
    </div>

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/sipadu.js') }}"></script>
    @stack('scripts')
</body>
</html>
