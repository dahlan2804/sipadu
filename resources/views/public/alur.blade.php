@extends('layouts.public')

@section('title', 'Alur Pengaduan')

@section('content')
    <section class="hero" style="padding:3.5rem 0 4.5rem">
        <div class="container">
            <div class="col-lg-8 fade-up">
                <span class="hero-badge mb-3"><span class="dot"></span> Panduan</span>
                <h1 style="font-size:clamp(1.8rem,3.4vw,2.6rem)">Alur pengaduan dari laporan hingga selesai</h1>
                <p class="lead mb-0">
                    Pahami setiap tahapan agar laporan Anda dapat diproses lebih cepat dan tepat sasaran.
                </p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7">
                    @php
                        $tahapan = [
                            ['Lapor tanpa akun', 'Mahasiswa langsung mengisi formulir pengaduan tanpa membuat akun, cukup dengan email aktif untuk melacak status laporan.', 'bi-pencil-square'],
                            ['Lengkapi detail laporan', 'Pilih kategori, lalu uraikan kronologi secara lengkap. Lokasi dan tanggal kejadian bersifat opsional sehingga cukup diisi bila Anda mengetahuinya. Lampirkan foto atau dokumen pendukung (maksimal 3 berkas, 4 MB per berkas).', 'bi-list-check'],
                            ['Pilih identitas pelapor', 'Pilih "dengan identitas" untuk komunikasi lanjutan, atau "anonim" bila kebijakan kampus mengizinkan. Identitas anonim tidak ditampilkan kepada admin maupun pimpinan.', 'bi-incognito'],
                            ['Verifikasi admin', 'Admin memeriksa kelengkapan dan kesesuaian laporan. Bila tidak memenuhi ketentuan, pengaduan ditolak disertai alasan yang jelas.', 'bi-shield-check'],
                            ['Penanganan unit terkait', 'Pengaduan diteruskan ke unit berwenang. Admin memberikan tanggapan resmi dan memperbarui status secara berkala.', 'bi-gear-wide-connected'],
                            ['Selesai', 'Setelah perbaikan dilakukan, status diubah menjadi "Selesai". Pelapor dapat memantau riwayat status, membaca tanggapan, dan memberi penilaian kepuasan melalui halaman lacak tiket.', 'bi-check2-circle'],
                        ];
                    @endphp

                    @foreach ($tahapan as $i => $tahap)
                        <div class="d-flex gap-3 mb-4">
                            <div class="flex-shrink-0">
                                <span class="step-num" style="position:static;display:grid">{{ $i + 1 }}</span>
                            </div>
                            <div class="flex-grow-1 pb-4" style="border-bottom:1px solid #eef2f8">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <i class="bi {{ $tahap[2] }} text-gold"></i>
                                    <h3 class="h6 mb-0">{!! $tahap[0] !!}</h3>
                                </div>
                                <p class="text-muted-2 mb-0" style="font-size:.88rem">{!! $tahap[1] !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="col-lg-5">
                    <div class="panel p-4 mb-4">
                        <h3 class="h6 mb-3">Arti status pengaduan</h3>
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <span class="badge-soft badge-warning"><i class="bi bi-hourglass-split"></i> Menunggu Verifikasi</span>
                                <p class="text-muted-2 mb-0 mt-2" style="font-size:.82rem">Laporan baru masuk dan menunggu pemeriksaan admin.</p>
                            </div>
                            <div>
                                <span class="badge-soft badge-info"><i class="bi bi-search"></i> Sedang Ditinjau</span>
                                <p class="text-muted-2 mb-0 mt-2" style="font-size:.82rem">Laporan telah diverifikasi dan sedang ditelaah unit terkait.</p>
                            </div>
                            <div>
                                <span class="badge-soft badge-primary"><i class="bi bi-gear-wide-connected"></i> Diproses</span>
                                <p class="text-muted-2 mb-0 mt-2" style="font-size:.82rem">Tindakan perbaikan atau penyelesaian sedang berjalan.</p>
                            </div>
                            <div>
                                <span class="badge-soft badge-success"><i class="bi bi-check2-circle"></i> Selesai</span>
                                <p class="text-muted-2 mb-0 mt-2" style="font-size:.82rem">Pengaduan telah ditangani. Pelapor dapat memberi penilaian melalui halaman lacak tiket.</p>
                            </div>
                            <div>
                                <span class="badge-soft badge-danger"><i class="bi bi-x-circle"></i> Ditolak</span>
                                <p class="text-muted-2 mb-0 mt-2" style="font-size:.82rem">Laporan tidak dapat diproses, disertai alasan yang jelas.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4" style="background:#0b1f3a;border-radius:18px;color:#fff">
                        <h3 class="h6 mb-2" style="color:#fff">Tips agar laporan cepat ditangani</h3>
                        <ul class="mb-3 ps-3" style="font-size:.84rem;color:rgba(255,255,255,.75)">
                            <li>Pilih kategori yang paling sesuai agar laporan cepat diteruskan.</li>
                            <li>Sertakan lokasi dan waktu kejadian bila diketahui agar penanganan lebih cepat.</li>
                            <li>Lampirkan bukti foto/dokumen bila tersedia.</li>
                            <li>Hindari laporan yang bersifat menyerang pribadi.</li>
                        </ul>
                        <a href="{{ route('tracking.index') }}" class="btn btn-gold btn-sm">Lacak pengaduan</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
