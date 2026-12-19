@extends('layouts.dashboard')

@section('title', 'Laporan Pengaduan')
@section('page_title', 'Laporan Pengaduan')
@section('page_subtitle', 'Susun dan unduh laporan pengaduan mahasiswa')

@section('content')
    <div class="panel mb-4">
        <div class="panel-body">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2 align-items-end">
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label" for="dari">Dari tanggal</label>
                    <input type="date" class="form-control" id="dari" name="dari" value="{{ $filters['dari'] ?? '' }}">
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label" for="sampai">Sampai tanggal</label>
                    <input type="date" class="form-control" id="sampai" name="sampai" value="{{ $filters['sampai'] ?? '' }}">
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Complaint::statusLabels() as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label" for="category">Kategori</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">Semua kategori</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}" @selected((string) ($filters['category'] ?? '') === (string) $item->id)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 d-flex gap-2">
                    <button class="btn btn-navy w-100" type="submit">Terapkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="fw-600 text-navy" style="font-size:.9rem">{{ $filterLabel }}</div>
            <div class="text-muted-2" style="font-size:.78rem">Data per {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.pdf', request()->query()) }}" class="btn btn-outline-navy btn-sm">
                <i class="bi bi-filetype-pdf me-1"></i>Unduh PDF
            </a>
            <a href="{{ route('admin.reports.excel', request()->query()) }}" class="btn btn-gold btn-sm">
                <i class="bi bi-filetype-xlsx me-1"></i>Unduh Excel
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="value">{{ number_format($summary['total']) }}</div>
                <div class="label">Total Pengaduan</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="value">{{ number_format($summary['selesai']) }}</div>
                <div class="label">Selesai</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="value">{{ $summary['persentase'] }}%</div>
                <div class="label">Tingkat Penyelesaian</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="value">{{ $summary['rata_hari'] }}</div>
                <div class="label">Rata-rata Hari</div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h6>Data Pengaduan</h6>
            <span class="text-muted-2" style="font-size:.78rem">{{ $complaints->total() }} baris</span>
        </div>
        <div class="table-responsive">
            <table class="table table-sipadu align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tiket</th>
                        <th>Tanggal</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                        <th>Durasi</th>
                        <th>Rating</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($complaints as $index => $item)
                        <tr>
                            <td>{{ $complaints->firstItem() + $index }}</td>
                            <td class="fw-600" style="font-size:.78rem">{{ $item->ticket_number }}</td>
                            <td style="font-size:.78rem">{{ $item->created_at->format('d/m/Y') }}</td>
                            <td style="font-size:.82rem">{{ Str::limit($item->judul, 44) }}</td>
                            <td style="font-size:.78rem">{{ $item->category?->nama }}</td>
                            <td style="font-size:.78rem">{{ $item->pelaporNama() }}</td>
                            <td>@include('partials.status-badge', ['status' => $item->status])</td>
                            <td style="font-size:.78rem">{{ $item->durasiPenyelesaianHari() !== null ? $item->durasiPenyelesaianHari().' hari' : '—' }}</td>
                            <td style="font-size:.78rem">{{ $item->rating?->nilai ? $item->rating->nilai.'/5' : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted-2 py-5">Tidak ada data pada periode/filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $complaints->links() }}</div>
    </div>
@endsection
