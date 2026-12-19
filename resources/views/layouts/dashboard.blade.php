<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIPADU</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
    <link href="{{ asset('vendor/fonts/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sipadu.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body class="app-body">
    @php($user = auth()->user())
    <div class="sidebar-backdrop"></div>

    <div class="app-shell">
        @include('partials.sidebar')

        <div class="app-main">
            <header class="app-topbar">
                <button class="btn btn-ghost d-xl-none px-2" type="button" data-sidebar-toggle aria-label="Buka menu">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <div class="flex-grow-1 min-w-0">
                    <p class="page-title text-truncate">@yield('page_title', 'Dashboard')</p>
                    <p class="page-sub d-none d-sm-block">@yield('page_subtitle', $user->roleLabel().' • SIPADU STMIK Dharmapala Riau')</p>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('notifications.index') }}" class="topbar-icon" aria-label="Notifikasi">
                        <i class="bi bi-bell"></i>
                        @if (($unreadCount = $user->unreadNotificationCount()) > 0)
                            <span class="dot-count">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                        @endif
                    </a>

                    <div class="dropdown">
                        <button class="btn btn-light d-flex align-items-center gap-2 border" type="button" data-bs-toggle="dropdown" style="border-radius:12px">
                            <span class="d-grid place-items-center" style="width:32px;height:32px;border-radius:9px;background:#0b1f3a;color:#c9a227;display:grid;place-items:center;font-weight:700;font-size:.8rem">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </span>
                            <span class="d-none d-md-block text-start" style="line-height:1.15">
                                <span class="d-block fw-600" style="font-size:.82rem">{{ Str::limit($user->name, 18) }}</span>
                                <span class="d-block text-muted-2" style="font-size:.7rem">{{ $user->roleLabel() }}</span>
                            </span>
                            <i class="bi bi-chevron-down small text-muted"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius:14px;min-width:230px">
                            <li class="px-3 py-2">
                                <div class="fw-600" style="font-size:.85rem">{{ $user->name }}</div>
                                <div class="text-muted-2" style="font-size:.75rem">{{ $user->email }}</div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('notifications.index') }}"><i class="bi bi-bell me-2"></i>Notifikasi</a></li>
                            <li><a class="dropdown-item" href="{{ route('password.edit') }}"><i class="bi bi-key me-2"></i>Ubah Password</a></li>
                            <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-house-door me-2"></i>Halaman Publik</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="app-content">
                @include('partials.flash')
                @yield('content')
            </main>

            <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between gap-2">
                <span>&copy; {{ date('Y') }} SIPADU — STMIK Dharmapala Riau</span>
                <span>Sistem Informasi Pengaduan Mahasiswa</span>
            </footer>
        </div>
    </div>

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
    <script src="{{ asset('js/sipadu.js') }}"></script>
    @stack('scripts')
</body>
</html>
