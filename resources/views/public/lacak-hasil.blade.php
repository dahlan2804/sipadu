@extends('layouts.public')

@section('title', 'Hasil Pelacakan '.$complaint->ticket_number)

@section('content')
    <section class="section" style="padding-top:3rem">
        <div class="container">
            @include('partials.flash')

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="panel p-4 p-md-5 mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                            <div>
                                <div class="text-muted-2" style="font-size:.72rem;letter-spacing:.12em;text-transform:uppercase">Nomor Tiket</div>
                                <div class="h5 mb-1">{{ $complaint->ticket_number }}</div>
                                <div class="text-muted-2" style="font-size:.8rem">
                                    Dikirim {{ $complaint->created_at->translatedFormat('d F Y, H:i') }} WIB
                                </div>
                            </div>
                            @include('partials.status-badge', ['status' => $complaint->status])
                        </div>

                        <h1 class="h5 mb-2">{{ $complaint->judul }}</h1>

                        <div class="d-flex flex-wrap gap-3 mb-3" style="font-size:.82rem;color:#64748b">
                            <span><i class="bi bi-tag me-1"></i>{{ $complaint->category?->nama }}</span>
                            @if ($complaint->lokasi)
                                <span>
                                    <i class="bi bi-geo-alt me-1"></i>{{ \App\Support\LokasiKampus::labelRingkas($complaint->lokasi) }}
                                    @php($keteranganLokasi = \App\Support\LokasiKampus::keterangan($complaint->lokasi))
                                    @if ($keteranganLokasi)
                                        <span class="d-block" style="font-size:.72rem;padding-left:1.15rem;color:#94a3b8">{{ $keteranganLokasi }}</span>
                                    @endif
                                </span>
                            @endif
                            @if ($complaint->tanggal_kejadian)
                                <span><i class="bi bi-calendar-event me-1"></i>{{ $complaint->tanggal_kejadian->translatedFormat('d F Y') }}</span>
                            @endif
                            <span><i class="bi bi-incognito me-1"></i>{{ $complaint->is_anonymous ? 'Anonim' : 'Dengan identitas' }}</span>
                        </div>

                        <div class="p-3" style="background:#f9fbff;border:1px solid #eef2f8;border-radius:12px">
                            <div class="fw-600 mb-1" style="font-size:.8rem">Deskripsi</div>
                            <p class="mb-0 text-muted-2" style="font-size:.88rem;white-space:pre-line">{{ $complaint->deskripsi }}</p>
                        </div>

                        @if ($complaint->status === 'ditolak' && $complaint->alasan_penolakan)
                            <div class="alert mt-3 mb-0" style="background:#fdecec;color:#a11616;border:0;border-radius:12px">
                                <div class="fw-600 mb-1"><i class="bi bi-x-circle me-1"></i>Alasan penolakan</div>
                                <div style="font-size:.86rem">{{ $complaint->alasan_penolakan }}</div>
                            </div>
                        @endif
                    </div>

                    <div class="panel mb-4">
                        <div class="panel-header">
                            <h6><i class="bi bi-chat-left-text me-2 text-gold"></i>Tanggapan Admin</h6>
                            <span class="text-muted-2" style="font-size:.76rem">{{ $complaint->responses->where('is_internal', false)->count() }} tanggapan</span>
                        </div>
                        <div class="panel-body">
                            @forelse ($complaint->responses->where('is_internal', false) as $response)
                                <div class="d-flex gap-3 {{ ! $loop->last ? 'mb-4 pb-4 border-bottom' : '' }}">
                                    <span class="flex-shrink-0" style="width:38px;height:38px;border-radius:11px;background:#eef2f9;display:grid;place-items:center;color:#0b1f3a">
                                        <i class="bi bi-person-badge"></i>
                                    </span>
                                    <div>
                                        <div class="fw-600" style="font-size:.86rem">{{ $response->penulisNama() }}</div>
                                        <div class="text-muted-2" style="font-size:.74rem">{{ $response->created_at->translatedFormat('d M Y, H:i') }} WIB</div>
                                        <p class="mb-0 mt-2 text-muted-2" style="font-size:.88rem;white-space:pre-line">{{ $response->pesan }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="bi bi-chat-dots fs-2 text-muted" style="opacity:.4"></i>
                                    <p class="text-muted-2 mb-0 mt-2" style="font-size:.86rem">
                                        Belum ada tanggapan. Pengaduan Anda sedang dalam proses penanganan.
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    @if ($complaint->attachments->isNotEmpty())
                        <div class="panel">
                            <div class="panel-header"><h6>Lampiran</h6></div>
                            <div class="panel-body">
                                <div class="d-flex flex-column gap-2">
                                    @foreach ($complaint->attachments as $file)
                                        <div class="attachment-tile">
                                            <i class="bi {{ $file->ikon() }} fs-4 text-navy"></i>
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="text-truncate fw-600" style="font-size:.84rem">{{ $file->original_name }}</div>
                                                <div class="text-muted-2" style="font-size:.74rem">{{ $file->ukuranManusiawi() }}</div>
                                            </div>
                                            <a href="{{ $file->url() }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-navy">
                                                <i class="bi bi-box-arrow-up-right me-1"></i>Buka
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                                <p class="text-muted-2 mb-0 mt-3" style="font-size:.78rem">
                                    Lampiran dapat dibuka selama sesi pelacakan tiket ini aktif.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <div class="panel mb-4">
                        <div class="panel-header"><h6>Riwayat Status</h6></div>
                        <div class="panel-body">
                            <div class="timeline">
                                @foreach ($complaint->histories as $history)
                                    <div class="timeline-item {{ $loop->last ? 'is-done' : '' }}">
                                        <span class="timeline-dot"></span>
                                        <div class="timeline-title">{{ $history->labelTo() }}</div>
                                        <div class="timeline-meta">{{ $history->created_at->translatedFormat('d M Y, H:i') }} WIB</div>
                                        @if ($history->catatan)
                                            <p class="text-muted-2 mb-0 mt-1" style="font-size:.8rem">{{ $history->catatan }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    @if ($complaint->status === \App\Models\Complaint::STATUS_SELESAI && ! $complaint->rating)
                        <div class="panel mb-4" id="penilaian">
                            <div class="panel-header"><h6>Beri Penilaian</h6></div>
                            <div class="panel-body">
                                <p class="text-muted-2" style="font-size:.84rem">
                                    Seberapa puas Anda dengan penanganan pengaduan ini?
                                </p>
                                <form method="POST" action="{{ route('tracking.rating', $complaint->ticket_number) }}">
                                    @csrf
                                    <label class="form-label" for="nilai" style="font-size:.8rem">Nilai kepuasan</label>
                                    <select class="form-select @error('nilai') is-invalid @enderror" id="nilai" name="nilai" required>
                                        <option value="">Pilih nilai...</option>
                                        @foreach ([5 => 'Sangat Puas', 4 => 'Puas', 3 => 'Cukup', 2 => 'Kurang', 1 => 'Sangat Kurang'] as $nilai => $label)
                                            <option value="{{ $nilai }}" @selected((int) old('nilai') === $nilai)>{{ $nilai }} — {{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('nilai')<div class="invalid-feedback">{{ $message }}</div>@enderror

                                    <label class="form-label mt-3" for="komentar" style="font-size:.8rem">Komentar (opsional)</label>
                                    <textarea class="form-control @error('komentar') is-invalid @enderror" id="komentar" name="komentar" rows="3" maxlength="500"
                                              placeholder="Tuliskan pengalaman Anda...">{{ old('komentar') }}</textarea>
                                    @error('komentar')<div class="invalid-feedback">{{ $message }}</div>@enderror

                                    <button class="btn btn-gold w-100 mt-3" type="submit">
                                        <i class="bi bi-star me-1"></i>Kirim Penilaian
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if ($complaint->rating)
                        <div class="panel mb-4">
                            <div class="panel-header"><h6>Penilaian Anda</h6></div>
                            <div class="panel-body">
                                <div class="d-flex align-items-center gap-1 mb-1" style="color:#c9a227;font-size:1.05rem">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $complaint->rating->nilai ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                    <span class="ms-2 fw-600" style="font-size:.82rem;color:#0b1f3a">{{ $complaint->rating->label() }}</span>
                                </div>
                                @if ($complaint->rating->komentar)
                                    <p class="text-muted-2 mb-0" style="font-size:.84rem">{{ $complaint->rating->komentar }}</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="p-4" style="background:#0b1f3a;border-radius:18px;color:#fff">
                        <h6 class="mb-2" style="color:#fff">Simpan akses pelacakan</h6>
                        <p style="font-size:.84rem;color:rgba(255,255,255,.72)">
                            Simpan nomor tiket <strong>{{ $complaint->ticket_number }}</strong> dan email pelapor.
                            Gunakan keduanya pada halaman Lacak Tiket untuk membuka pengaduan ini kembali,
                            membaca tanggapan, dan memberi penilaian setelah status selesai.
                        </p>
                        <a href="{{ route('tracking.index') }}" class="btn btn-gold w-100">Buka Halaman Lacak</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
