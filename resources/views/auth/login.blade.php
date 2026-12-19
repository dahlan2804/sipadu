@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1 class="h4 mb-1">Masuk ke SIPADU</h1>
    <p class="text-muted-2 mb-4" style="font-size:.88rem">Gunakan akun kampus Anda untuk mengakses layanan pengaduan.</p>

    <form method="POST" action="{{ route('login.store') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                       value="{{ old('email') }}" placeholder="nama@stmikharmapalariau.ac.id" required autofocus autocomplete="username">
            </div>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                       placeholder="Masukkan password" required autocomplete="current-password">
                <button class="btn btn-outline-navy" type="button" id="togglePassword" aria-label="Tampilkan password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
                <label class="form-check-label" for="remember" style="font-size:.84rem">Ingat saya</label>
            </div>
            <span class="text-muted-2" style="font-size:.78rem">Lupa password? Hubungi admin SIPADU</span>
        </div>

        <button type="submit" class="btn btn-navy w-100 btn-lg">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
    </form>

    <p class="text-center text-muted-2 mt-4 mb-0" style="font-size:.85rem">
        Mahasiswa tidak perlu akun. <a href="{{ route('public.report.create') }}" class="fw-600 text-navy">Kirim pengaduan tanpa akun</a>
    </p>

@endsection

@push('scripts')
<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        var input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
        this.querySelector('i').className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
</script>
@endpush
