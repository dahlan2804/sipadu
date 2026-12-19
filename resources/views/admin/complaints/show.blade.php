@extends('layouts.dashboard')

@section('title', $complaint->ticket_number)
@section('page_title', 'Kelola Pengaduan')
@section('page_subtitle', $complaint->ticket_number)

@section('content')
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.complaints.index') }}" class="btn btn-sm btn-ghost"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <span class="badge-soft badge-secondary align-self-center">{{ $complaint->ticket_number }}</span>
        @include('partials.status-badge', ['status' => $complaint->status])
        @if ($complaint->is_anonymous)
            <span class="badge-soft badge-warning align-self-center"><i class="bi bi-incognito"></i> Pengaduan Anonim</span>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="panel mb-4">
                <div class="panel-header">
                    <h6 class="mb-0">{{ $complaint->judul }}</h6>
                </div>
                <div class="panel-body">
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6 col-lg-3">
                            <div class="text-muted-2" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.08em">Kategori</div>
                            <div class="fw-600" style="font-size:.85rem">{{ $complaint->category?->nama }}</div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="text-muted-2" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.08em">Tanggal Kejadian</div>
                            <div class="fw-600" style="font-size:.85rem">{{ $complaint->tanggal_kejadian?->translatedFormat('d M Y') ?? '—' }}</div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="text-muted-2" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.08em">Lokasi</div>
                            <div class="fw-600" style="font-size:.85rem;overflow-wrap:anywhere">{{ $complaint->lokasi ?: '—' }}</div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="text-muted-2" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.08em">Dikirim</div>
                            <div class="fw-600" style="font-size:.85rem">{{ $complaint->created_at->translatedFormat('d M Y, H:i') }}</div>
                        </div>
                    </div>

                    <div class="p-3" style="background:#f9fbff;border:1px solid #eef2f8;border-radius:12px">
                        <div class="fw-600 mb-1" style="font-size:.8rem">Deskripsi Pengaduan</div>
                        <p class="mb-0 text-muted-2" style="font-size:.88rem;white-space:pre-line">{{ $complaint->deskripsi }}</p>
                    </div>

                    @if ($complaint->alasan_penolakan)
                        <div class="alert mt-3 mb-0" style="background:#fdecec;color:#a11616;border:0;border-radius:12px">
                            <strong class="d-block mb-1" style="font-size:.82rem">Alasan penolakan</strong>
                            <span style="font-size:.86rem">{{ $complaint->alasan_penolakan }}</span>
                        </div>
                    @endif

                    @if ($complaint->attachments->isNotEmpty())
                        <div class="mt-4">
                            <div class="fw-600 mb-2" style="font-size:.82rem">Lampiran ({{ $complaint->attachments->count() }})</div>
                            <div class="row g-2">
                                @foreach ($complaint->attachments as $file)
                                    <div class="col-md-6">
                                        <a href="{{ $file->url() }}" target="_blank" rel="noopener" class="attachment-tile">
                                            <span class="attachment-thumb d-grid" style="place-items:center;background:#f7f9fd">
                                                <i class="bi {{ $file->ikon() }} text-navy"></i>
                                            </span>
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="text-truncate fw-600" style="font-size:.8rem">{{ $file->original_name }}</div>
                                                <div class="text-muted-2" style="font-size:.72rem">{{ $file->ukuranManusiawi() }}</div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <p class="text-muted-2 mt-3 mb-0" style="font-size:.82rem"><i class="bi bi-paperclip me-1"></i>Tidak ada lampiran.</p>
                    @endif
                </div>
            </div>

            {{-- Verifikasi --}}
            @if ($complaint->status === \App\Models\Complaint::STATUS_MENUNGGU)
                <div class="panel mb-4">
                    <div class="panel-header"><h6><i class="bi bi-shield-check me-2 text-gold"></i>Verifikasi Pengaduan</h6></div>
                    <div class="panel-body">
                        <p class="text-muted-2" style="font-size:.85rem">
                            Periksa kelengkapan laporan. Setelah diverifikasi, status berubah menjadi
                            <strong>Sedang Ditinjau</strong> dan pelapor berakun menerima notifikasi.
                        </p>
                        <form method="POST" action="{{ route('admin.complaints.verify', $complaint) }}" class="d-flex flex-wrap gap-2">
                            @csrf
                            <input type="text" class="form-control flex-grow-1" name="catatan" style="max-width:420px"
                                   placeholder="Catatan verifikasi (opsional)">
                            <button class="btn btn-navy" type="submit"><i class="bi bi-check2-circle me-1"></i>Verifikasi Sekarang</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Ubah status --}}
            @unless ($complaint->isClosed())
                <div class="panel mb-4">
                    <div class="panel-header"><h6><i class="bi bi-arrow-repeat me-2 text-gold"></i>Ubah Status</h6></div>
                    <div class="panel-body">
                        <form method="POST" action="{{ route('admin.complaints.status', $complaint) }}">
                            @csrf
                            @method('PATCH')
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="status">Status Baru</label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        @foreach ($statuses as $value => $label)
                                            <option value="{{ $value }}" @selected($complaint->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label" for="catatan">Catatan / Alasan</label>
                                    <input type="text" class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan"
                                           value="{{ old('catatan') }}" placeholder="Wajib diisi bila status diubah menjadi Ditolak">
                                    @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-text mt-2">
                                Status <strong>Ditolak</strong> membutuhkan alasan. Status <strong>Selesai</strong> mencatat waktu penyelesaian dan membuka penilaian pelapor melalui halaman lacak.
                            </div>
                            <button class="btn btn-navy mt-3" type="submit"><i class="bi bi-check2 me-1"></i>Simpan Status</button>
                        </form>
                    </div>
                </div>

                {{-- Tanggapan --}}
                <div class="panel mb-4">
                    <div class="panel-header"><h6><i class="bi bi-chat-left-text me-2 text-gold"></i>Berikan Tanggapan</h6></div>
                    <div class="panel-body">
                        <form method="POST" action="{{ route('admin.complaints.respond', $complaint) }}">
                            @csrf
                            <textarea class="form-control @error('pesan') is-invalid @enderror" name="pesan" rows="4" required
                                      placeholder="Tuliskan tanggapan resmi untuk pelapor...">{{ old('pesan') }}</textarea>
                            @error('pesan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="is_internal" id="is_internal" value="1">
                                    <label class="form-check-label" for="is_internal" style="font-size:.82rem">
                                        Catatan internal (tidak terlihat pelapor)
                                    </label>
                                </div>
                                <button class="btn btn-navy" type="submit"><i class="bi bi-send me-1"></i>Kirim Tanggapan</button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="alert" style="background:#f7f9fd;border:1px solid #e6eaf2;border-radius:12px;font-size:.85rem;color:#475569">
                    <i class="bi bi-lock me-1"></i>
                    Pengaduan ini sudah ditutup ({{ $complaint->statusLabel() }}). Status dan tanggapan baru tidak dapat ditambahkan.
                </div>
            @endunless

            {{-- Riwayat tanggapan --}}
            <div class="panel">
                <div class="panel-header">
                    <h6>Riwayat Tanggapan</h6>
                    <span class="text-muted-2" style="font-size:.76rem">{{ $complaint->responses->count() }} tanggapan</span>
                </div>
                <div class="panel-body">
                    @forelse ($complaint->responses as $response)
                        <div class="d-flex gap-3 {{ ! $loop->last ? 'mb-4 pb-4 border-bottom' : '' }}">
                            <span class="flex-shrink-0" style="width:38px;height:38px;border-radius:11px;background:{{ $response->is_internal ? '#fff4e0' : '#eef2f9' }};display:grid;place-items:center;color:#0b1f3a">
                                <i class="bi {{ $response->is_internal ? 'bi-sticky' : 'bi-person-badge' }}"></i>
                            </span>
                            <div class="flex-grow-1">
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <span class="fw-600" style="font-size:.85rem">{{ $response->penulisNama() }}</span>
                                    @if ($response->is_internal)
                                        <span class="badge-soft badge-warning" style="font-size:.66rem">Internal</span>
                                    @endif
                                    <span class="text-muted-2" style="font-size:.74rem">{{ $response->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>
                                <p class="mb-0 mt-1 text-muted-2" style="font-size:.86rem;white-space:pre-line">{{ $response->pesan }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted-2 text-center mb-0 py-3" style="font-size:.85rem">Belum ada tanggapan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="panel mb-4">
                <div class="panel-header"><h6>Data Pelapor</h6></div>
                <div class="panel-body">
                    @if ($complaint->is_anonymous)
                        <div class="text-center py-3">
                            <span class="icon-circle gold mx-auto mb-2"><i class="bi bi-incognito"></i></span>
                            <div class="fw-600">Pelapor Anonim</div>
                            <p class="text-muted-2 mb-0 mt-2" style="font-size:.8rem">
                                Identitas disembunyikan sesuai kebijakan perlindungan pelapor.
                                Tanggapan tetap dapat dipantau pelapor melalui halaman lacak tiket.
                            </p>
                        </div>
                    @else
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span style="width:44px;height:44px;border-radius:12px;background:#0b1f3a;color:#c9a227;display:grid;place-items:center;font-weight:700">
                                {{ $complaint->user?->mahasiswa?->inisial() ?? mb_strtoupper(mb_substr($complaint->pelaporNama(), 0, 1)) }}
                            </span>
                            <div>
                                <div class="fw-600" style="font-size:.88rem">{{ $complaint->pelaporNama() }}</div>
                                <div class="text-muted-2" style="font-size:.76rem">{{ $complaint->pelaporEmail() ?? '—' }}</div>
                            </div>
                        </div>

                        @if ($complaint->isGuestReport())
                            <div class="badge-soft badge-secondary mb-3" style="font-size:.7rem">
                                <i class="bi bi-person-dash"></i> Dikirim tanpa akun
                            </div>
                        @endif

                        <div class="d-flex flex-column gap-2" style="font-size:.82rem">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted-2">NIM</span><span class="fw-600">{{ $complaint->pelaporNim() ?? '—' }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted-2">Program Studi</span><span class="fw-600">{{ $complaint->user?->mahasiswa?->program_studi ?? '—' }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted-2">Angkatan</span><span class="fw-600">{{ $complaint->user?->mahasiswa?->angkatan ?? '—' }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted-2">No. HP</span><span class="fw-600">{{ $complaint->user?->mahasiswa?->no_hp ?? '—' }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="panel mb-4">
                <div class="panel-header"><h6>Riwayat Status</h6></div>
                <div class="panel-body">
                    <div class="timeline">
                        @foreach ($complaint->histories as $history)
                            <div class="timeline-item">
                                <span class="timeline-dot"></span>
                                <div class="timeline-title">{{ $history->labelTo() }}</div>
                                <div class="timeline-meta">
                                    {{ $history->created_at->translatedFormat('d M Y, H:i') }}
                                    @if ($history->user) • {{ $history->user->name }} @endif
                                </div>
                                @if ($history->catatan)
                                    <p class="text-muted-2 mb-0 mt-1" style="font-size:.78rem">{{ $history->catatan }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header"><h6>Penilaian Pelapor</h6></div>
                <div class="panel-body">
                    @if ($complaint->rating)
                        <div class="d-flex align-items-center gap-1" style="color:#c9a227;font-size:1.1rem">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $complaint->rating->nilai ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                            <span class="ms-2 fw-600" style="font-size:.8rem;color:#0b1f3a">{{ $complaint->rating->nilai }}/5</span>
                        </div>
                        @if ($complaint->rating->komentar)
                            <p class="text-muted-2 mb-0 mt-2" style="font-size:.82rem">"{{ $complaint->rating->komentar }}"</p>
                        @endif
                    @else
                        <p class="text-muted-2 mb-0" style="font-size:.82rem">
                            {{ $complaint->status === 'selesai' ? 'Menunggu penilaian pelapor.' : 'Penilaian tersedia setelah pengaduan selesai.' }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
