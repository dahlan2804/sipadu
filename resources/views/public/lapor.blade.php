@extends('layouts.public')

@section('title', 'Lapor Tanpa Akun')
@section('meta_description', 'Sampaikan pengaduan, kritik, atau saran kepada STMIK DHARMAPALA tanpa perlu membuat akun. Cukup isi formulir dan simpan nomor tiket untuk melacak statusnya.')

@section('content')
    <section class="section" style="padding-top:3.5rem">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <span class="eyebrow">Pelaporan Tanpa Akun</span>
                        <h1 class="h3 mt-2 mb-2">Sampaikan laporan atau aspirasi Anda</h1>
                        <p class="text-muted-2 mb-0">
                            Tidak perlu membuat akun. Isi formulir di bawah ini, lalu simpan nomor tiket dan email
                            yang Anda gunakan untuk memantau status pengaduan.
                        </p>
                    </div>

                    @include('partials.flash')

                    <form method="POST" action="{{ route('public.report.store') }}" enctype="multipart/form-data" novalidate>
                        @csrf

                        <div class="panel mb-4">
                            <div class="panel-header">
                                <h6><i class="bi bi-pencil-square me-2 text-gold"></i>Informasi Pengaduan</h6>
                                <span class="badge-soft badge-warning"><i class="bi bi-shield-lock"></i> Data aman</span>
                            </div>
                            <div class="panel-body">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
                                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                            <option value="">— Pilih kategori —</option>
                                            @foreach ($kategori as $item)
                                                <option value="{{ $item->id }}" @selected(old('category_id') == $item->id)>{{ $item->nama }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="tanggal_kejadian">Tanggal Kejadian <span class="text-muted-2 fw-normal">(opsional)</span></label>
                                        <input type="date" class="form-control @error('tanggal_kejadian') is-invalid @enderror" id="tanggal_kejadian"
                                               name="tanggal_kejadian" value="{{ old('tanggal_kejadian') }}" max="{{ date('Y-m-d') }}">
                                        @error('tanggal_kejadian')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="lokasi">Lokasi Kejadian <span class="text-muted-2 fw-normal">(opsional)</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                        <select class="form-select @error('lokasi') is-invalid @enderror" id="lokasi" name="lokasi">
                                            @include('partials.opsi-lokasi', ['selected' => old('lokasi')])
                                        </select>
                                    </div>
                                    @error('lokasi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    <div class="form-text">Pilih ruangan/area kampus yang paling sesuai. Kosongkan bila tidak diketahui.</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="deskripsi">Deskripsi Lengkap <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="7"
                                              placeholder="Uraikan kronologi, dampak, serta pihak yang sudah Anda hubungi (bila ada)."
                                              required data-counter="#charCount">{{ old('deskripsi') }}</textarea>
                                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="d-flex justify-content-between form-text">
                                        <span>Minimal 30 karakter. Semakin detail, semakin mudah ditindaklanjuti.</span>
                                        <span><span id="charCount">0</span>/5000</span>
                                    </div>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label" for="lampiran">Lampiran Pendukung <span class="text-muted-2 fw-normal">(opsional, maks. 3 berkas)</span></label>
                                    <input type="file" class="form-control @error('lampiran.*') is-invalid @enderror" id="lampiran" name="lampiran[]"
                                           accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx" multiple>
                                    @error('lampiran.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    @error('lampiran')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    <div class="form-text">Format JPG, PNG, WEBP, PDF, DOC, atau DOCX. Maksimal 4 MB per berkas.</div>
                                </div>
                            </div>
                        </div>

                        <div class="panel mb-4">
                            <div class="panel-header"><h6><i class="bi bi-person-badge me-2 text-gold"></i>Identitas Pelapor</h6></div>
                            <div class="panel-body">
                                <div class="row g-2 mb-3">
                                    <div class="col-md-6">
                                        <label class="d-block p-3 h-100" style="border:1px solid {{ old('identitas', 'terbuka') === 'terbuka' ? '#c9a227' : '#e6eaf2' }};border-radius:12px;cursor:pointer">
                                            <div class="form-check mb-1">
                                                <input class="form-check-input" type="radio" name="identitas" id="identitas_terbuka" value="terbuka"
                                                       @checked(old('identitas', 'terbuka') === 'terbuka')>
                                                <label class="form-check-label fw-600" for="identitas_terbuka">Dengan identitas</label>
                                            </div>
                                            <div class="text-muted-2" style="font-size:.8rem">
                                                Nama Anda tercatat agar admin dapat meminta klarifikasi.
                                            </div>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="d-block p-3 h-100" style="border:1px solid {{ old('identitas') === 'anonim' ? '#c9a227' : '#e6eaf2' }};border-radius:12px;cursor:pointer">
                                            <div class="form-check mb-1">
                                                <input class="form-check-input" type="radio" name="identitas" id="identitas_anonim" value="anonim"
                                                       @checked(old('identitas') === 'anonim')>
                                                <label class="form-check-label fw-600" for="identitas_anonim">Anonim</label>
                                            </div>
                                            <div class="text-muted-2" style="font-size:.8rem">
                                                Nama tidak ditampilkan kepada admin/pimpinan. Email tetap diperlukan untuk melacak tiket.
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                @error('identitas')<div class="text-danger mb-3" style="font-size:.82rem">{{ $message }}</div>@enderror

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="nama_pelapor">Nama Lengkap <span class="text-muted-2 fw-normal">(wajib bila tidak anonim)</span></label>
                                        <input type="text" class="form-control @error('nama_pelapor') is-invalid @enderror" id="nama_pelapor" name="nama_pelapor"
                                               value="{{ old('nama_pelapor') }}" maxlength="120" placeholder="Nama Anda">
                                        @error('nama_pelapor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="nim">NIM <span class="text-muted-2 fw-normal">(opsional)</span></label>
                                        <input type="text" class="form-control @error('nim') is-invalid @enderror" id="nim" name="nim"
                                               value="{{ old('nim') }}" maxlength="30" placeholder="Contoh: 2023010001">
                                        @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="email">Email untuk Pelacakan <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                                                   value="{{ old('email') }}" placeholder="nama@email.com" maxlength="150" required>
                                        </div>
                                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                        <div class="form-text">Nomor tiket + email ini dipakai untuk melacak status pengaduan Anda.</div>
                                    </div>
                                </div>

                                <div class="form-check mt-3 pt-3" style="border-top:1px solid #eef2f8">
                                    <input class="form-check-input @error('setuju') is-invalid @enderror" type="checkbox" id="setuju" name="setuju" value="1" @checked(old('setuju'))>
                                    <label class="form-check-label" for="setuju" style="font-size:.82rem">
                                        Saya menyatakan informasi ini benar dan memahami bahwa pengaduan palsu dapat dikenakan sanksi.
                                    </label>
                                    @error('setuju')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 form-actions">
                            <button type="submit" class="btn btn-navy btn-lg"><i class="bi bi-send me-2"></i>Kirim Pengaduan</button>
                            <a href="{{ route('tracking.index') }}" class="btn btn-outline-navy btn-lg">Lacak Tiket</a>
                        </div>
                    </form>
                </div>

                <div class="col-lg-4">
                    <div class="panel mb-4">
                        <div class="panel-header"><h6>Cara kerja</h6></div>
                        <div class="panel-body">
                            <ol class="text-muted-2 mb-0 ps-3" style="font-size:.84rem">
                                <li class="mb-2">Isi formulir tanpa membuat akun.</li>
                                <li class="mb-2">Catat nomor tiket yang muncul setelah laporan terkirim.</li>
                                <li class="mb-2">Pantau progres lewat menu <a href="{{ route('tracking.index') }}">Lacak Tiket</a> dengan nomor tiket dan email Anda.</li>
                                <li>Tanggapan admin terlihat pada halaman pelacakan.</li>
                            </ol>
                        </div>
                    </div>

                    <div class="panel mb-4">
                        <div class="panel-header"><h6>Ketentuan Pengaduan</h6></div>
                        <div class="panel-body">
                            <ul class="text-muted-2 mb-0 ps-3" style="font-size:.83rem">
                                <li class="mb-2">Gunakan bahasa yang sopan dan tidak menyerang pribadi.</li>
                                <li class="mb-2">Sertakan bukti pendukung bila memungkinkan.</li>
                                <li class="mb-2">Satu pengaduan untuk satu permasalahan.</li>
                                <li class="mb-2">Laporan palsu dapat dikenakan sanksi akademik.</li>
                                <li>Pengaduan anonim tetap diverifikasi kelengkapannya.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="p-4" style="background:#0b1f3a;border-radius:18px;color:#fff">
                        <h6 class="mb-2" style="color:#fff"><i class="bi bi-info-circle me-1 text-gold"></i> Petugas kampus?</h6>
                        <p style="font-size:.84rem;color:rgba(255,255,255,.72)">
                            Admin dan pimpinan masuk untuk memverifikasi, menanggapi, serta memantau pengaduan.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="{{ route('login') }}" class="btn btn-gold">Masuk</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
