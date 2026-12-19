<footer class="public-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="brand mb-3" style="color:#fff">
                    <img src="{{ asset('images/logo-mark.png') }}" alt="SIPADU" class="brand-mark">
                    <span class="brand-text">SIPADU<small style="color:rgba(255,255,255,.5)">STMIK Dharmapala</small></span>
                </div>
                <h3 class="h5 mb-3" style="color:#fff; max-width: 20rem;">Melesat Menuju Masa Depan Digital</h3>
                <p class="mb-3" style="font-size:.86rem; max-width: 22rem;">
                    STMIK Dharmapala Riau merupakan Sekolah Tinggi Manajemen Informatika dan Komputer di
                    Pekanbaru, Riau. SIPADU menjadi kanal resmi penyampaian aspirasi, kritik, saran, dan
                    laporan mahasiswa secara daring, aman, dan transparan.
                </p>
                <p class="mb-3 d-flex gap-2 align-items-start" style="font-size:.84rem">
                    <i class="bi bi-geo-alt text-gold"></i><span>Pekanbaru, Riau - Indonesia</span>
                </p>
                <div class="d-flex gap-2">
                    <a href="{{ route('public.kontak') }}" class="topbar-icon" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.16);color:#fff" aria-label="Kontak">
                        <i class="bi bi-envelope"></i>
                    </a>
                    <a href="{{ route('public.alur') }}" class="topbar-icon" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.16);color:#fff" aria-label="Alur pengaduan">
                        <i class="bi bi-diagram-3"></i>
                    </a>
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Jelajahi Kampus</h6>
                <ul class="list-unstyled d-flex flex-column gap-2" style="font-size:.86rem">
                    <li><a href="{{ route('public.tentang') }}">Tentang Dharmapala</a></li>
                    <li><a href="{{ route('public.statistik') }}">Statistik Pengaduan</a></li>
                    <li><a href="{{ route('public.alur') }}">Alur Pengaduan</a></li>
                    <li><a href="{{ route('public.kontak') }}">Kontak Kampus</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Tautan Penting</h6>
                <ul class="list-unstyled d-flex flex-column gap-2" style="font-size:.86rem">
                    <li><a href="{{ route('public.report.create') }}">Lapor Tanpa Akun</a></li>
                    <li><a href="{{ route('tracking.index') }}">Lacak Pengaduan</a></li>
                    <li><a href="{{ route('login') }}">Masuk</a></li>
                </ul>
            </div>

            <div class="col-lg-4">
                <h6>Mari Terhubung</h6>
                <ul class="list-unstyled d-flex flex-column gap-2" style="font-size:.86rem">
                    <li class="d-flex gap-2"><i class="bi bi-geo-alt text-gold"></i><span>Jl. Samanhudi No. 13, Kel. Sago, Kec. Senapelan, Pekanbaru, Riau</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-envelope text-gold"></i><a href="mailto:stmik.dpr@stmikharmapalariau.ac.id">stmik.dpr@stmikharmapalariau.ac.id</a></li>
                    <li class="d-flex gap-2"><i class="bi bi-telephone text-gold"></i><a href="tel:+6282288468889">082288468889</a></li>
                    <li class="d-flex gap-2"><i class="bi bi-clock text-gold"></i><span>Senin – Jumat, 08.00 – 16.00 WIB</span></li>
                </ul>
            </div>
        </div>

        <div class="divider d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>Copyright &copy; {{ date('Y') }} STMIK Dharmapala Riau. Hak cipta dilindungi.</span>
            <span>SIPADU v1.0 — Sistem Informasi Pengaduan Mahasiswa</span>
        </div>
    </div>
</footer>
