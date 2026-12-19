@extends('layouts.public')

@section('title', 'Lacak Pengaduan')

@section('content')
    <section class="section" style="padding-top:3.5rem">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="text-center mb-4">
                        <span class="eyebrow">Pelacakan</span>
                        <h1 class="h3 mt-2 mb-2">Lacak status pengaduan Anda</h1>
                        <p class="text-muted-2 mb-0">
                            Masukkan nomor tiket dan email yang Anda gunakan saat mengirim pengaduan.
                            Akun tidak diperlukan.
                        </p>
                    </div>

                    @include('partials.flash')

                    <div class="panel p-4 p-md-5">
                        <form method="POST" action="{{ route('tracking.search') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="ticket_number" class="form-label">Nomor Tiket</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-ticket-perforated"></i></span>
                                    <input type="text" class="form-control @error('ticket_number') is-invalid @enderror"
                                           id="ticket_number" name="ticket_number" value="{{ old('ticket_number') }}"
                                           placeholder="PGD-251118-A1B2" required>
                                </div>
                                @error('ticket_number')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label">Email Pelapor</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email" value="{{ old('email') }}"
                                           placeholder="nama@stmikharmapalariau.ac.id" required>
                                </div>
                                <div class="form-text">Gunakan email yang Anda isi saat melapor — baik melalui akun maupun tanpa akun.</div>
                            </div>

                            <button type="submit" class="btn btn-navy w-100 btn-lg">
                                <i class="bi bi-search me-2"></i>Lacak Pengaduan
                            </button>
                        </form>

                        @if ($tracked->isNotEmpty())
                            <div class="mt-4 pt-4" style="border-top:1px solid #eef2f8">
                                <div class="fw-600 mb-2" style="font-size:.85rem">Tiket yang baru Anda lacak</div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($tracked as $ticket)
                                        <a href="{{ route('tracking.result', $ticket) }}" class="badge-soft badge-primary">
                                            <i class="bi bi-arrow-right-short"></i>{{ $ticket }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="d-flex gap-3 mt-4 p-3" style="background:#f7f9fd;border:1px solid #e6eaf2;border-radius:14px">
                        <i class="bi bi-shield-lock text-navy fs-5"></i>
                        <div style="font-size:.82rem;color:#475569">
                            <strong class="d-block text-navy">Kenapa perlu email?</strong>
                            Nomor tiket dan email diverifikasi bersama agar riwayat pengaduan tidak dapat diakses
                            oleh pihak yang tidak berhak.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
