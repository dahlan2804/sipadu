<nav class="public-nav sticky-top">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logo-mark.png') }}" alt="SIPADU" class="brand-mark">
                <span class="brand-text">SIPADU<small>STMIK Dharmapala</small></span>
            </a>

            <ul class="nav d-none d-lg-flex align-items-center gap-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.tentang') ? 'active' : '' }}" href="{{ route('public.tentang') }}">Tentang</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.alur') ? 'active' : '' }}" href="{{ route('public.alur') }}">Alur Pengaduan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.statistik') ? 'active' : '' }}" href="{{ route('public.statistik') }}">Statistik</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.kontak') ? 'active' : '' }}" href="{{ route('public.kontak') }}">Kontak</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.report.*') ? 'active' : '' }}" href="{{ route('public.report.create') }}">Lapor</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('tracking.index') }}" class="btn btn-ghost btn-sm d-none d-md-inline-flex">
                    <i class="bi bi-search me-1"></i> Lacak Tiket
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-navy btn-sm">
                        <i class="bi bi-grid-1x2 me-1"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-navy btn-sm d-none d-sm-inline-flex">Masuk</a>
                    <a href="{{ route('public.report.create') }}" class="btn btn-navy btn-sm">Lapor</a>
                @endauth

                <button class="btn btn-ghost btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#navMobile" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
            </div>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-end" tabindex="-1" id="navMobile" style="max-width: 300px;">
    <div class="offcanvas-header">
        <span class="brand">
            <img src="{{ asset('images/logo-mark.png') }}" alt="SIPADU" class="brand-mark">
            <span class="brand-text">SIPADU<small>STMIK Dharmapala</small></span>
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-flex flex-column gap-1">
            <a class="nav-link" href="{{ route('home') }}">Beranda</a>
            <a class="nav-link" href="{{ route('public.tentang') }}">Tentang</a>
            <a class="nav-link" href="{{ route('public.alur') }}">Alur Pengaduan</a>
            <a class="nav-link" href="{{ route('public.statistik') }}">Statistik</a>
            <a class="nav-link" href="{{ route('public.kontak') }}">Kontak</a>
            <a class="nav-link" href="{{ route('tracking.index') }}">Lacak Tiket</a>
            <a class="nav-link" href="{{ route('public.report.create') }}">Lapor Tanpa Akun</a>
        </div>
        <hr>
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-navy w-100">Dashboard</a>
        @else
            <div class="d-grid gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-navy">Masuk</a>
                <a href="{{ route('public.report.create') }}" class="btn btn-navy">Lapor Tanpa Akun</a>
            </div>
        @endauth
    </div>
</div>
