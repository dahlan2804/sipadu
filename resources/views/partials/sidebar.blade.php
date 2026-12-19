@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
    $isPimpinan = $user->isPimpinan();
    $pendingCount = $isAdmin
        ? \App\Models\Complaint::where('status', \App\Models\Complaint::STATUS_MENUNGGU)->count()
        : 0;
@endphp

<aside class="sidebar">
    <a href="{{ route('home') }}" class="brand">
        <img src="{{ asset('images/logo-mark.png') }}" alt="SIPADU" class="brand-mark">
        <span class="brand-text">SIPADU<small>STMIK Dharmapala</small></span>
    </a>

    <nav class="sidebar-nav">
        @if ($isAdmin)
            <span class="sidebar-label">Menu Admin</span>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.complaints.index') }}" class="sidebar-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}">
                <i class="bi bi-inbox"></i> Pengaduan
                @if ($pendingCount > 0)
                    <span class="badge rounded-pill bg-warning text-dark">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Kategori
            </a>
            <span class="sidebar-label">Pelaporan</span>
            <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> Laporan
            </a>
            <a href="{{ route('admin.activity.index') }}" class="sidebar-link {{ request()->routeIs('admin.activity.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Log Aktivitas
            </a>
        @endif

        @if ($isPimpinan)
            <span class="sidebar-label">Menu Pimpinan</span>
            <a href="{{ route('pimpinan.dashboard') }}" class="sidebar-link {{ request()->routeIs('pimpinan.dashboard') ? 'active' : '' }}">
                <i class="bi bi-graph-up-arrow"></i> Dashboard Statistik
            </a>
            <a href="{{ route('pimpinan.reports.index') }}" class="sidebar-link {{ request()->routeIs('pimpinan.reports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Laporan Pengaduan
            </a>

            <span class="sidebar-label">Pemantauan</span>
            <a href="{{ route('public.statistik') }}" class="sidebar-link">
                <i class="bi bi-bar-chart"></i> Statistik Publik
            </a>
        @endif

    </nav>

    <div class="sidebar-user">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span style="width:36px;height:36px;border-radius:10px;background:rgba(201,162,39,.18);color:#c9a227;display:grid;place-items:center;font-weight:700;font-size:.8rem">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </span>
            <div class="min-w-0">
                <div class="text-truncate" style="font-size:.82rem;font-weight:600;color:#fff">{{ $user->name }}</div>
                <div style="font-size:.7rem;color:rgba(255,255,255,.55)">{{ $user->roleLabel() }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm w-100" type="submit" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.14)">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </button>
        </form>
    </div>
</aside>
