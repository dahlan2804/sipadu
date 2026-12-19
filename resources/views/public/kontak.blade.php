@extends('layouts.public')

@section('title', 'Kontak')

@section('content')
    <section class="hero" style="padding:3.5rem 0 4.5rem">
        <div class="container">
            <div class="col-lg-8 fade-up">
                <span class="hero-badge mb-3"><span class="dot"></span> Hubungi Kami</span>
                <h1 style="font-size:clamp(1.8rem,3.4vw,2.6rem)">Kontak &amp; layanan SIPADU</h1>
                <p class="lead mb-0">
                    Untuk pertanyaan teknis terkait akun atau pengaduan, hubungi pengelola SIPADU
                    melalui kanal resmi berikut.
                </p>
            </div>
        </div>
    </section>

    <section class="section pt-0" style="padding-top:2.5rem">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card-soft p-4 h-100">
                        <span class="icon-circle gold mb-3"><i class="bi bi-geo-alt"></i></span>
                        <h3 class="h6 mb-2">Alamat Kampus</h3>
                        <p class="text-muted-2 mb-3" style="font-size:.88rem">
                            STMIK Dharmapala Riau<br>
                            Jl. Samanhudi No. 13, Kel. Sago<br>
                            Kec. Senapelan, Pekanbaru, Riau
                        </p>
                        <span class="badge-soft badge-secondary"><i class="bi bi-buildings"></i> Kampus Utama</span>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card-soft p-4 h-100">
                        <span class="icon-circle gold mb-3"><i class="bi bi-headset"></i></span>
                        <h3 class="h6 mb-2">Layanan Pengaduan</h3>
                        <p class="text-muted-2 mb-3" style="font-size:.88rem">
                            Unit Layanan Mahasiswa<br>
                            Gedung A, Lantai 1
                        </p>
                        <div class="d-flex flex-column gap-2" style="font-size:.86rem">
                            <a href="mailto:stmik.dpr@stmikharmapalariau.ac.id" class="d-flex align-items-center gap-2 text-navy">
                                <i class="bi bi-envelope text-gold"></i> stmik.dpr@stmikharmapalariau.ac.id
                            </a>
                            <a href="tel:+6282288468889" class="d-flex align-items-center gap-2 text-navy">
                                <i class="bi bi-telephone text-gold"></i> 082288468889
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card-soft p-4 h-100">
                        <span class="icon-circle gold mb-3"><i class="bi bi-clock"></i></span>
                        <h3 class="h6 mb-2">Jam Layanan</h3>
                        <div class="d-flex flex-column gap-2" style="font-size:.86rem">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted-2">Senin – Kamis</span><span class="fw-600">08.00 – 16.00</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted-2">Jumat</span><span class="fw-600">08.00 – 11.30</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted-2">Sabtu – Minggu</span><span class="fw-600">Tutup</span>
                            </div>
                        </div>
                        <div class="mt-3 p-2" style="background:#fffdf6;border:1px solid #f2e4b3;border-radius:10px;font-size:.78rem;color:#8a6d0d">
                            <i class="bi bi-info-circle me-1"></i> SIPADU tetap dapat diakses 24 jam.
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-lg-7">
                    <div class="panel p-4 h-100">
                        <h3 class="h6 mb-3">Sebelum menghubungi kami</h3>
                        <p class="text-muted-2" style="font-size:.88rem">
                            Sebagian besar pertanyaan dapat dijawab melalui panduan berikut:
                        </p>
                        <div class="accordion accordion-flush" id="faq">
                            <div class="accordion-item border-0">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed px-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        Bagaimana cara memantau status pengaduan?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faq">
                                    <div class="accordion-body px-0 pt-0 text-muted-2" style="font-size:.86rem">
                                        Gunakan fitur <a href="{{ route('tracking.index') }}">Lacak Pengaduan</a> dengan nomor tiket
                                        dan email yang Anda daftarkan saat melapor untuk melihat status, tanggapan, dan
                                        memberi penilaian.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item border-0">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed px-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        Apakah pengaduan anonim benar-benar rahasia?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faq">
                                    <div class="accordion-body px-0 pt-0 text-muted-2" style="font-size:.86rem">
                                        Ya. Pada pengaduan anonim, identitas pelapor hanya tersimpan untuk keperluan audit internal dan
                                        tidak ditampilkan kepada admin maupun pimpinan pada antarmuka sistem.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item border-0">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed px-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        Berapa lama pengaduan ditangani?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faq">
                                    <div class="accordion-body px-0 pt-0 text-muted-2" style="font-size:.86rem">
                                        Verifikasi dilakukan maksimal 2 hari kerja. Waktu penyelesaian bergantung pada kompleksitas
                                        permasalahan dan unit yang menangani. Rata-rata penyelesaian dapat dilihat pada halaman
                                        <a href="{{ route('public.statistik') }}">Statistik</a>.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="p-4 h-100" style="background:linear-gradient(150deg,#0b1f3a,#16375f);border-radius:20px;color:#fff">
                        <h3 class="h6 mb-3" style="color:#fff">Butuh bantuan cepat?</h3>
                        <p style="font-size:.86rem;color:rgba(255,255,255,.72)">
                            Kirim email dengan subjek <strong style="color:#c9a227">[SIPADU]</strong> disertai NIM dan nomor tiket
                            bila ada. Tim kami akan merespons pada jam kerja.
                        </p>
                        <div class="d-grid gap-2 mt-4">
                            <a href="mailto:stmik.dpr@stmikharmapalariau.ac.id?subject=%5BSIPADU%5D%20Bantuan%20Akun" class="btn btn-gold">
                                <i class="bi bi-envelope me-2"></i>Email Pengelola
                            </a>
                            <a href="{{ route('public.alur') }}" class="btn btn-outline-light-2">
                                <i class="bi bi-diagram-3 me-2"></i>Baca Alur Pengaduan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
