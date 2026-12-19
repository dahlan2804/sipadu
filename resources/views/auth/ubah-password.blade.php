@extends('layouts.dashboard')

@section('title', 'Ubah Password')
@section('page_title', 'Ubah Password')
@section('page_subtitle', 'Ganti password akun '.auth()->user()->roleLabel().' Anda')

@section('content')
    <div class="row g-4">
        <div class="col-xl-7">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h6><i class="bi bi-key me-2 text-gold"></i>Formulir Ubah Password</h6>
                        <span class="text-muted-2" style="font-size:.76rem">Masukkan password lama untuk memverifikasi perubahan</span>
                    </div>
                </div>
                <div class="panel-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label" for="current_password">Password Lama</label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                   id="current_password" name="current_password" autocomplete="current-password" required>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="password">Password Baru</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password" minlength="8" autocomplete="new-password" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Minimal 8 karakter, berbeda dari password lama, dan harus sama dengan konfirmasi.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="password_confirmation"
                                   name="password_confirmation" minlength="8" autocomplete="new-password" required>
                        </div>

                        <button class="btn btn-navy" type="submit">
                            <i class="bi bi-shield-check me-1"></i>Simpan Password Baru
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
