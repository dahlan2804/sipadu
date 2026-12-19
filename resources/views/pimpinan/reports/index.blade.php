@extends('layouts.dashboard')

@section('title', 'Laporan Pengaduan')
@section('page_title', 'Laporan Pengaduan &amp; Kinerja')
@section('page_subtitle', 'Unduh laporan resmi dalam format PDF atau Excel')

@section('content')
    <div class="panel mb-4">
        <div class="panel-body">
            <form method="GET" action="{{ route('pimpinan.reports.index') }}" class="row g-2 align-items-end">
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
                <div class="col-lg-2">
                    <button class="btn btn-navy w-100" type="submit">Terapkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <div class="fw-600 text-navy" style="font-size:.9rem">{{ $filterLabel }}</div>
            <div class="text-muted-2" style="font-size:.78rem">Dicetak {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pimpinan.reports.pdf', request()->query()) }}" class="btn btn-outline-navy btn-sm">
                <i class="bi bi-filetype-pdf me-1"></i>Unduh PDF
            </a>
            <a href="{{ route('pimpinan.reports.excel', request()->query()) }}" class="btn btn-gold btn-sm">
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

    <div class="panel mb-4">
        <div class="panel-header">
            <h6>Rekapitulasi per Kategori</h6>
            <span class="text-muted-2" style="font-size:.76rem">Seluruh kategori (tanpa filter)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-sipadu">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th class="text-center">Masuk</th>
                        <th class="text-center">Selesai</th>
                        <th class="text-center">Berjalan</th>
                        <th class="text-center">Rata Hari</th>
                        <th style="min-width:120px">Rasio Penyelesaian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoriStats as $row)
                        <tr>
                            <td style="font-size:.82rem" class="fw-600">{{ $row->nama }}</td>
                            <td class="text-center">{{ $row->total }}</td>
                            <td class="text-center">{{ $row->selesai }}</td>
                            <td class="text-center">{{ $row->berjalan }}</td>
                            <td class="text-center">{{ $row->rata_hari ?? '—' }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:6px;border-radius:99px">
                                        <div class="progress-bar" style="width:{{ $row->persentase }}%;background:#c9a227"></div>
                                    </div>
                                    <span style="font-size:.74rem;color:#64748b">{{ $row->persentase }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted-2 py-4">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h6>Rincian Pengaduan</h6>
            <span class="text-muted-2" style="font-size:.78rem">{{ $complaints->total() }} baris</span>
        </div>
        <div class="table-responsive">
            <table class="table table-sipadu align-middle">
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th>Tanggal</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                        <th>Durasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($complaints as $item)
                        <tr>
                            <td class="fw-600" style="font-size:.76rem">{{ $item->ticket_number }}</td>
                            <td style="font-size:.76rem">{{ $item->created_at->format('d/m/Y') }}</td>
                            <td style="font-size:.8rem">{{ Str::limit($item->judul, 42) }}</td>
                            <td style="font-size:.76rem">{{ $item->category?->nama }}</td>
                            <td style="font-size:.76rem">{{ $item->pelaporNama() }}</td>
                            <td>@include('partials.status-badge', ['status' => $item->status])</td>
                            <td style="font-size:.76rem">{{ $item->durasiPenyelesaianHari() !== null ? $item->durasiPenyelesaianHari().' hari' : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted-2 py-5">Tidak ada data pada filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $complaints->links() }}</div>
    </div>
@endsection
