@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Pantau dan kelola seluruh pengaduan mahasiswa')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="value">{{ number_format($ringkasan['total']) }}</div>
                        <div class="label">Total Pengaduan</div>
                    </div>
                    <span class="icon blue"><i class="bi bi-inbox"></i></span>
                </div>
                <div class="text-muted-2 mt-2" style="font-size:.75rem">+{{ $ringkasan['hari_ini'] }} hari ini</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="value">{{ number_format($ringkasan['menunggu']) }}</div>
                        <div class="label">Menunggu Verifikasi</div>
                    </div>
                    <span class="icon amber"><i class="bi bi-hourglass-split"></i></span>
                </div>
                <a href="{{ route('admin.complaints.index', ['status' => 'menunggu_verifikasi']) }}" class="text-navy mt-2 d-inline-block" style="font-size:.75rem;font-weight:600">Verifikasi sekarang <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="value">{{ number_format($ringkasan['diproses'] + $ringkasan['ditinjau']) }}</div>
                        <div class="label">Dalam Penanganan</div>
                    </div>
                    <span class="icon"><i class="bi bi-gear-wide-connected"></i></span>
                </div>
                <div class="text-muted-2 mt-2" style="font-size:.75rem">{{ $ringkasan['ditinjau'] }} ditinjau • {{ $ringkasan['diproses'] }} diproses</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="value">{{ $ringkasan['persentase_selesai'] }}%</div>
                        <div class="label">Tingkat Penyelesaian</div>
                    </div>
                    <span class="icon green"><i class="bi bi-check2-circle"></i></span>
                </div>
                <div class="text-muted-2 mt-2" style="font-size:.75rem">{{ $ringkasan['selesai'] }} selesai • {{ $ringkasan['ditolak'] }} ditolak</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="panel h-100">
                <div class="panel-header">
                    <div>
                        <h6>Pengaduan per Kategori</h6>
                        <span class="text-muted-2" style="font-size:.76rem">Distribusi laporan yang masuk</span>
                    </div>
                </div>
                <div class="panel-body">
                    <canvas id="kategoriChart" height="120"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="panel h-100">
                <div class="panel-header"><h6>Distribusi Status</h6></div>
                <div class="panel-body">
                    <canvas id="statusChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="panel mb-4">
                <div class="panel-header">
                    <h6><i class="bi bi-inbox me-2 text-gold"></i>Pengaduan Terbaru</h6>
                    <a href="{{ route('admin.complaints.index') }}" class="btn btn-sm btn-ghost">Semua pengaduan <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sipadu">
                        <thead>
                            <tr>
                                <th>Tiket</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Pelapor</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($terbaru as $item)
                                <tr>
                                    <td><span class="fw-600" style="font-size:.78rem">{{ $item->ticket_number }}</span></td>
                                    <td><div class="text-truncate" style="max-width:220px">{{ Str::limit($item->judul, 38) }}</div></td>
                                    <td class="text-muted-2" style="font-size:.8rem">{{ $item->category?->nama }}</td>
                                    <td style="font-size:.8rem">
                                        @if ($item->is_anonymous)
                                            <span class="text-muted-2"><i class="bi bi-incognito me-1"></i>Anonim</span>
                                        @else
                                            {{ $item->pelaporNama() }}
                                        @endif
                                    </td>
                                    <td>@include('partials.status-badge', ['status' => $item->status])</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.complaints.show', $item) }}" class="btn btn-sm btn-outline-navy">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted-2 py-4">Belum ada pengaduan masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h6><i class="bi bi-hourglass-split me-2 text-gold"></i>Perlu Verifikasi</h6>
                    <span class="badge-soft badge-warning">{{ $ringkasan['menunggu'] }} menunggu</span>
                </div>
                <div class="panel-body">
                    @forelse ($perluVerifikasi as $item)
                        <div class="d-flex justify-content-between align-items-center gap-2 {{ ! $loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
                            <div class="min-w-0">
                                <div class="fw-600 text-truncate" style="font-size:.85rem">{{ $item->judul }}</div>
                                <div class="text-muted-2" style="font-size:.74rem">
                                    {{ $item->ticket_number }} • {{ $item->category?->nama }} • {{ $item->created_at->diffForHumans() }}
                                </div>
                            </div>
                            <a href="{{ route('admin.complaints.show', $item) }}" class="btn btn-sm btn-navy flex-shrink-0">Periksa</a>
                        </div>
                    @empty
                        <div class="text-center py-3">
                            <i class="bi bi-check2-all fs-3 text-success" style="opacity:.6"></i>
                            <p class="text-muted-2 mb-0 mt-2" style="font-size:.85rem">Semua pengaduan telah diverifikasi.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="panel mb-4">
                <div class="panel-header"><h6>Ringkasan Cepat</h6></div>
                <div class="panel-body">
                    <div class="d-flex flex-column gap-3" style="font-size:.84rem">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted-2">Penilaian masuk</span>
                            <strong>{{ number_format($ringkasan['total_rating']) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted-2">Rata-rata penyelesaian</span>
                            <strong>{{ $ringkasan['rata_rata_hari'] }} hari</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted-2">Pengaduan bulan ini</span>
                            <strong>{{ $ringkasan['bulan_ini'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted-2">Rata-rata penilaian</span>
                            <strong>{{ $ringkasan['rata_rating'] }} / 5</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted-2">Ditolak</span>
                            <strong>{{ $ringkasan['ditolak'] }}</strong>
                        </div>
                    </div>
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-navy btn-sm"><i class="bi bi-file-earmark-bar-chart me-1"></i>Buat laporan</a>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost btn-sm"><i class="bi bi-tags me-1"></i>Kelola kategori</a>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h6>Aktivitas Terakhir</h6>
                    <a href="{{ route('admin.activity.index') }}" class="btn btn-sm btn-ghost">Log</a>
                </div>
                <div class="panel-body">
                    @forelse ($aktivitas as $log)
                        <div class="d-flex gap-2 {{ ! $loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
                            <span style="width:30px;height:30px;border-radius:9px;background:#eef2f9;display:grid;place-items:center;flex-shrink:0;font-size:.8rem">
                                <i class="bi bi-activity"></i>
                            </span>
                            <div>
                                <div style="font-size:.8rem;font-weight:600">{{ $log->aksi }}</div>
                                <div class="text-muted-2" style="font-size:.74rem">{{ Str::limit($log->deskripsi, 70) }}</div>
                                <div class="text-muted-2" style="font-size:.7rem">{{ $log->user?->name }} • {{ $log->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted-2 mb-0 text-center py-3" style="font-size:.84rem">Belum ada aktivitas tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        if (typeof Chart === 'undefined') return;

        var kategori = @json($kategoriStats->map(fn ($row) => ['nama' => $row->nama, 'total' => (int) $row->total])->values());
        var distribusi = @json($distribusi);
        var tren = @json($tren);

        new Chart(document.getElementById('kategoriChart'), {
            type: 'bar',
            data: {
                labels: kategori.map(function (k) { return k.nama; }),
                datasets: [{
                    label: 'Jumlah pengaduan',
                    data: kategori.map(function (k) { return k.total; }),
                    backgroundColor: '#0b1f3a',
                    borderRadius: 6,
                    maxBarThickness: 24
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0, color: '#64748b', font: { size: 10 } }, grid: { color: '#eef2f8' } },
                    y: { ticks: { color: '#64748b', font: { size: 10 } }, grid: { display: false } }
                }
            }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: distribusi.labels,
                datasets: [{
                    data: distribusi.data,
                    backgroundColor: ['#f0b429', '#38bdf8', '#4f6ef7', '#22c55e', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 10 }, padding: 8 } } }
            }
        });
    })();
</script>
@endpush
