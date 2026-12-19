@extends('layouts.public')

@section('title', 'Akses Ditolak')

@section('content')
    <section class="section" style="padding:5rem 0">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-6">
                    <div class="mx-auto mb-4" style="width:80px;height:80px;border-radius:24px;background:#fff4e0;color:#9a6100;display:grid;place-items:center;font-size:2rem">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h1 class="h3 mb-2">403 — Akses Ditolak</h1>
                    <p class="text-muted-2 mb-4">
                        Anda tidak memiliki hak akses untuk halaman ini. Pastikan Anda masuk dengan akun yang sesuai
                        (admin atau pimpinan kampus).
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ url()->previous() === url()->current() ? route('home') : url()->previous() }}" class="btn btn-outline-navy">Kembali</a>
                        <a href="{{ route('dashboard') }}" class="btn btn-navy">Ke Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
