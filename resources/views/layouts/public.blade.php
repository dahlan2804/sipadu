<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'SIPADU — Sistem Informasi Pengaduan Mahasiswa STMIK DHARMAPALA. Sampaikan aspirasi, kritik, saran, dan laporan secara aman dan transparan.')">
    <title>@yield('title', 'SIPADU') — STMIK DHARMAPALA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
    <link href="{{ asset('vendor/fonts/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sipadu.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body>
    @include('partials.public-navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.public-footer')

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
    <script src="{{ asset('js/sipadu.js') }}"></script>
    @stack('scripts')
</body>
</html>
