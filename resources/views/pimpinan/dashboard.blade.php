@extends('layouts.dashboard')

@section('title', 'Dashboard Pimpinan')
@section('page_title', 'Dashboard Pimpinan')
@section('page_subtitle', 'Ringkasan kinerja penanganan pengaduan mahasiswa')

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
                <div class="text-muted-2 mt-2" style="font-size:.75rem">{{ $ringkasan['bulan_ini'] }} masuk bulan ini</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="value">{{ $ringkasan['persentase_selesai'] }}%</div>
                        <div class="label">Penyelesaian</div>
                    </div>
                    <span class="icon green"><i class="bi bi-check2-circle"></i></span>
                </div>
                <div class="text-muted-2 mt-2" style="font-size:.75rem">{{ $ringkasan['selesai'] }} dari {{ $ringkasan['total'] }} pengaduan</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="value">{{ $ringkasan['rata_rata_hari'] }} <span style="font-size:.85rem;font-weight:600">hari</span></div>
                        <div class="label">Rata-rata Penyelesaian</div>
                    </div>
                    <span class="icon amber"><i class="bi bi-stopwatch"></i></span>
                </div>
                <div class="text-muted-2 mt-2" style="font-size:.75rem">{{ $ringkasan['belum_selesai'] }} masih berjalan</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="value">{{ $rataRating }} <span style="font-size:.85rem;font-weight:600">/ 5</span></div>
                        <div class="label">Kepuasan Pelapor</div>
                    </div>
                    <span class="icon gold"><i class="bi bi-star"></i></span>
                </div>
                <div class="text-muted-2 mt-2" style="font-size:.75rem">{{ $ringkasan['total_rating'] }} penilaian terkumpul</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="panel h-100">
                <div class="panel-header">
                    <div>
                        <h6>Tren Pengaduan &amp; Penyelesaian</h6>
                        <span class="text-muted-2" style="font-size:.76rem">Enam bulan terakhir</span>
                    </div>
                </div>
                <div class="panel-body">
                    <canvas id="trenChart" height="130"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="panel h-100">
                <div class="panel-header"><h6>Distribusi Status</h6></div>
                <div class="panel-body">
                    <canvas id="statusChart" height="210"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-7">
            <div class="panel h-100">
                <div class="panel-header">
                    <h6>Kategori Pengaduan Terbanyak</h6>
                    <a href="{{ route('pimpinan.reports.index') }}" class="btn btn-sm btn-ghost">Laporan <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="panel-body">
                    <canvas id="kategoriChart" height="150"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="panel h-100">
                <div class="panel-header"><h6>Kinerja Penanganan per Kategori</h6></div>
                <div class="table-responsive">
                    <table class="table table-sipadu">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th class="text-center">Masuk</th>
                                <th class="text-center">Selesai</th>
                                <th class="text-center">Rata Hari</th>
                                <th style="min-width:90px">Rasio</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kinerja as $row)
                                <tr>
                                    <td style="font-size:.8rem">{{ Str::limit($row->nama, 24) }}</td>
                                    <td class="text-center">{{ $row->total }}</td>
                                    <td class="text-center">{{ $row->selesai }}</td>
                                    <td class="text-center">{{ $row->rata_hari ?? '—' }}</td>
                                    <td>
                                        <div class="progress" style="height:6px;border-radius:99px">
                                            <div class="progress-bar" style="width:{{ $row->persentase }}%;background:#c9a227"></div>
                                        </div>
                                        <div class="text-muted-2" style="font-size:.7rem">{{ $row->persentase }}%</div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="panel h-100">
                <div class="panel-header"><h6>Pengaduan Terbaru yang Selesai</h6></div>
                <div class="table-responsive">
                    <table class="table table-sipadu">
                        <thead>
                            <tr><th>Tiket</th><th>Judul</th><th>Kategori</th><th>Selesai</th><th class="text-center">Durasi</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($terbaruSelesai as $item)
                                <tr>
                                    <td style="font-size:.76rem" class="fw-600">{{ $item->ticket_number }}</td>
                                    <td style="font-size:.8rem">{{ Str::limit($item->judul, 36) }}</td>
                                    <td style="font-size:.78rem">{{ $item->category?->nama }}</td>
                                    <td style="font-size:.76rem">{{ $item->selesai_at?->translatedFormat('d M Y') ?? '—' }}</td>
                                    <td class="text-center" style="font-size:.76rem">{{ $item->durasiPenyelesaianHari() ?? '—' }} hari</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted-2 py-4">Belum ada pengaduan selesai.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="panel h-100">
                <div class="panel-header"><h6>Penilaian Terbaru</h6></div>
                <div class="panel-body">
                    @forelse ($ratingTerbaru as $rating)
                        <div class="{{ ! $loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-600 text-truncate" style="font-size:.82rem;max-width:70%">
                                    {{ $rating->complaint?->judul }}
                                </span>
                                <span style="color:#c9a227;font-size:.8rem;white-space:nowrap">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $rating->nilai ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                </span>
                            </div>
                            @if ($rating->komentar)
                                <p class="text-muted-2 mb-0 mt-1" style="font-size:.78rem">"{{ Str::limit($rating->komentar, 90) }}"</p>
                            @endif
                            <div class="text-muted-2" style="font-size:.7rem">{{ $rating->created_at->diffForHumans() }}</div>
                        </div>
                    @empty
                        <p class="text-muted-2 text-center mb-0 py-3" style="font-size:.84rem">Belum ada penilaian pelapor.</p>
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

        var tren = @json($tren);
        var distribusi = @json($distribusi);
        var kategori = @json($kategoriStats->map(fn ($row) => ['nama' => $row->nama, 'total' => (int) $row->total])->values());

        new Chart(document.getElementById('trenChart'), {
            type: 'line',
            data: {
                labels: tren.labels,
                datasets: [
                    {
                        label: 'Masuk', data: tren.masuk,
                        borderColor: '#0b1f3a', backgroundColor: 'rgba(11,31,58,.08)',
                        fill: true, tension: .35, borderWidth: 2.5, pointRadius: 3
                    },
                    {
                        label: 'Selesai', data: tren.selesai,
                        borderColor: '#c9a227', backgroundColor: 'rgba(201,162,39,.12)',
                        fill: true, tension: .35, borderWidth: 2.5, pointRadius: 3
                    }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 11 } } } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0, color: '#64748b' }, grid: { color: '#eef2f8' } },
                    x: { ticks: { color: '#64748b' }, grid: { display: false } }
                }
            }
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: distribusi.labels,
                datasets: [{ data: distribusi.data, backgroundColor: ['#f0b429', '#38bdf8', '#4f6ef7', '#22c55e', '#ef4444'], borderWidth: 0 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '60%',
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 10 }, padding: 8 } } }
            }
        });

        new Chart(document.getElementById('kategoriChart'), {
            type: 'bar',
            data: {
                labels: kategori.map(function (k) { return k.nama; }),
                datasets: [{ label: 'Pengaduan', data: kategori.map(function (k) { return k.total; }), backgroundColor: '#0b1f3a', borderRadius: 6, maxBarThickness: 22 }]
            },
            options: {
                indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0, color: '#64748b', font: { size: 10 } }, grid: { color: '#eef2f8' } },
                    y: { ticks: { color: '#64748b', font: { size: 10 } }, grid: { display: false } }
                }
            }
        });
    })();
</script>
@endpush
