@extends('layouts.dashboard')

@section('title', 'Kelola Pengaduan')
@section('page_title', 'Pengaduan Mahasiswa')
@section('page_subtitle', 'Filter, telusuri, dan tindak lanjuti pengaduan')

@section('content')
    <div class="panel mb-4">
        <div class="panel-body">
            <form method="GET" action="{{ route('admin.complaints.index') }}" class="row g-2 align-items-end">
                <div class="col-lg-4">
                    <label class="form-label" for="search">Pencarian</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="search" name="search" value="{{ $filters['search'] ?? '' }}"
                               placeholder="Tiket, judul, lokasi, NIM, nama">
                    </div>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Complaint::statusLabels() as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label" for="category">Kategori</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">Semua</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}" @selected((string) ($filters['category'] ?? '') === (string) $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label" for="dari">Dari tanggal</label>
                    <input type="date" class="form-control" id="dari" name="dari" value="{{ $filters['dari'] ?? '' }}">
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label" for="sampai">Sampai tanggal</label>
                    <input type="date" class="form-control" id="sampai" name="sampai" value="{{ $filters['sampai'] ?? '' }}">
                </div>
                <div class="col-12 d-flex flex-wrap gap-2 mt-2">
                    <button class="btn btn-navy btn-sm" type="submit"><i class="bi bi-funnel me-1"></i>Terapkan Filter</button>
                    <a href="{{ route('admin.complaints.index') }}" class="btn btn-outline-navy btn-sm">Reset</a>
                    <a href="{{ route('admin.reports.excel', request()->query()) }}" class="btn btn-ghost btn-sm"><i class="bi bi-filetype-xlsx me-1"></i>Export Excel</a>
                    <a href="{{ route('admin.reports.pdf', request()->query()) }}" class="btn btn-ghost btn-sm"><i class="bi bi-filetype-pdf me-1"></i>Export PDF</a>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach (\App\Models\Complaint::STATUS_LABELS as $value => $label)
            <a href="{{ route('admin.complaints.index', array_merge(request()->except('page'), ['status' => $value])) }}"
               class="badge-soft {{ ($filters['status'] ?? '') === $value ? 'badge-primary' : 'badge-secondary' }}">
                {{ $label }} <strong class="ms-1">{{ $ringkasan[$value] ?? 0 }}</strong>
            </a>
        @endforeach
    </div>

    <div class="panel">
        <div class="panel-header">
            <h6>Daftar Pengaduan</h6>
            <span class="text-muted-2" style="font-size:.78rem">{{ number_format($totalFilter) }} data ditemukan</span>
        </div>

        <div class="table-responsive">
            <table class="table table-sipadu align-middle">
                <thead>
                    <tr>
                        <th>Tiket &amp; Tanggal</th>
                        <th>Pengaduan</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                        <th>Ditangani</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($complaints as $item)
                        <tr>
                            <td>
                                <div class="fw-600" style="font-size:.78rem">{{ $item->ticket_number }}</div>
                                <div class="text-muted-2" style="font-size:.72rem">{{ $item->created_at->translatedFormat('d M Y') }}</div>
                            </td>
                            <td>
                                <div class="fw-600" style="font-size:.85rem">{{ Str::limit($item->judul, 48) }}</div>
                                <div class="d-flex flex-wrap text-muted-2" style="font-size:.72rem;gap:.1rem .65rem">
                                    <span style="overflow-wrap:anywhere"><i class="bi bi-tag me-1"></i>{{ $item->category?->nama }}</span>
                                    <span style="overflow-wrap:anywhere" @if ($item->lokasi) title="{{ $item->lokasi }}" @endif><i class="bi bi-geo-alt me-1"></i>{{ \App\Support\LokasiKampus::labelRingkas($item->lokasi) ?? 'Lokasi tidak diisi' }}</span>
                                </div>
                            </td>
                            <td style="font-size:.8rem">
                                @if ($item->is_anonymous)
                                    <span class="text-muted-2"><i class="bi bi-incognito me-1"></i>Anonim</span>
                                @else
                                    <div class="fw-600">{{ $item->pelaporNama() }}</div>
                                    <div class="text-muted-2" style="font-size:.72rem">
                                        {{ $item->pelaporNim() }}
                                        @if ($item->isGuestReport())
                                            <span class="badge-soft badge-secondary ms-1" style="font-size:.62rem">Tanpa akun</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td>@include('partials.status-badge', ['status' => $item->status])</td>
                            <td style="font-size:.78rem">
                                {{ $item->handledBy?->name ? Str::limit($item->handledBy->name, 16) : '—' }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.complaints.show', $item) }}" class="btn btn-sm btn-outline-navy">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted-2 py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2" style="opacity:.4"></i>
                                Tidak ada pengaduan yang cocok dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">{{ $complaints->links() }}</div>
    </div>
@endsection
