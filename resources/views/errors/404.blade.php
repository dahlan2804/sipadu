@extends('layouts.public')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
    <section class="section" style="padding:5rem 0">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-6">
                    <div class="mx-auto mb-4" style="width:80px;height:80px;border-radius:24px;background:#eef2f9;color:#0b1f3a;display:grid;place-items:center;font-size:2rem">
                        <i class="bi bi-compass"></i>
                    </div>
                    <h1 class="h3 mb-2">404 — Halaman Tidak Ditemukan</h1>
                    <p class="text-muted-2 mb-4">
                        Halaman yang Anda cari mungkin sudah dipindahkan atau alamatnya salah ketik.
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('home') }}" class="btn btn-navy">Kembali ke Beranda</a>
                        <a href="{{ route('tracking.index') }}" class="btn btn-outline-navy">Lacak Pengaduan</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
