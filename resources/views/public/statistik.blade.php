@extends('layouts.public')

@section('title', 'Statistik Pengaduan')

@section('content')
    <section class="hero" style="padding:3.5rem 0 4.5rem">
        <div class="container">
            <div class="col-lg-8 fade-up">
                <span class="hero-badge mb-3"><span class="dot"></span> Transparansi Layanan</span>
                <h1 style="font-size:clamp(1.8rem,3.4vw,2.6rem)">Statistik pengaduan mahasiswa</h1>
                <p class="lead mb-0">
                    Data di bawah dihitung langsung dari basis data SIPADU dan diperbarui setiap kali halaman dimuat.
                </p>
            </div>
        </div>
    </section>

    <section class="section pt-0" style="padding-top:2.5rem">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="value">{{ number_format($statistik['total']) }}</div>
                                <div class="label">Total Pengaduan</div>
                            </div>
                            <span class="icon blue"><i class="bi bi-inbox"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="value">{{ number_format($statistik['selesai']) }}</div>
                                <div class="label">Selesai</div>
                            </div>
                            <span class="icon green"><i class="bi bi-check2-circle"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="value">{{ number_format($statistik['diproses']) }}</div>
                                <div class="label">Dalam Penanganan</div>
                            </div>
                            <span class="icon amber"><i class="bi bi-gear-wide-connected"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="value">{{ $statistik['persentase'] }}%</div>
                                <div class="label">Tingkat Penyelesaian</div>
                            </div>
                            <span class="icon gold"><i class="bi bi-graph-up-arrow"></i></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-4">
                <div class="col-lg-8">
                    <div class="panel h-100">
                        <div class="panel-header">
                            <div>
                                <h6>Tren Pengaduan 6 Bulan Terakhir</h6>
                                <span class="text-muted-2" style="font-size:.78rem">Perbandingan laporan masuk dan yang diselesaikan</span>
                            </div>
                        </div>
                        <div class="panel-body">
                            <canvas id="trenChart" height="140"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="panel h-100">
                        <div class="panel-header">
                            <h6>Distribusi Status</h6>
                        </div>
                        <div class="panel-body">
                            <canvas id="statusChart" height="220"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-lg-8">
                    <div class="panel">
                        <div class="panel-header">
                            <h6>Rekapitulasi per Kategori</h6>
                            <span class="text-muted-2" style="font-size:.78rem">Diurutkan dari yang terbanyak</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sipadu align-middle">
                                <thead>
                                    <tr>
                                        <th>Kategori</th>
                                        <th class="text-center">Masuk</th>
                                        <th class="text-center">Selesai</th>
                                        <th class="text-center">Berjalan</th>
                                        <th style="min-width:140px">Penyelesaian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($kategoriStats as $row)
                                        <tr>
                                            <td class="fw-600">{{ $row->nama }}</td>
                                            <td class="text-center">{{ $row->total }}</td>
                                            <td class="text-center">{{ $row->selesai }}</td>
                                            <td class="text-center">{{ $row->berjalan }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="progress flex-grow-1" style="height:6px;border-radius:99px">
                                                        <div class="progress-bar" style="width:{{ $row->persentase }}%;background:#c9a227"></div>
                                                    </div>
                                                    <span style="font-size:.76rem;color:#64748b">{{ $row->persentase }}%</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted-2 py-4">Belum ada data pengaduan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="panel p-4 mb-4">
                        <h6 class="mb-3">Ringkasan Layanan</h6>
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted-2" style="font-size:.85rem">Rata-rata penyelesaian</span>
                                <strong class="text-navy">{{ $statistik['rata_hari'] }} hari</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted-2" style="font-size:.85rem">Pengaduan bulan ini</span>
                                <strong class="text-navy">{{ $statistik['bulan_ini'] }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted-2" style="font-size:.85rem">Rata-rata kepuasan</span>
                                <strong class="text-navy">{{ $statistik['rata_rating'] }} / 5</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted-2" style="font-size:.85rem">Kategori aktif</span>
                                <strong class="text-navy">{{ $statistik['kategori'] }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="p-4" style="background:#f7f9fd;border:1px solid #e6eaf2;border-radius:18px">
                        <h6 class="mb-2">Punya pengaduan?</h6>
                        <p class="text-muted-2" style="font-size:.84rem">
                            Sampaikan tanpa membuat akun. Setiap laporan akan diverifikasi dan ditindaklanjuti.
                        </p>
                        <a href="{{ route('public.report.create') }}" class="btn btn-navy w-100">Lapor Tanpa Akun</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        if (typeof Chart === 'undefined') return;

        var tren = @json($tren);
        var distribusi = @json($distribusi);

        new Chart(document.getElementById('trenChart'), {
            type: 'bar',
            data: {
                labels: tren.labels,
                datasets: [
                    { label: 'Masuk', data: tren.masuk, backgroundColor: '#0b1f3a', borderRadius: 6, maxBarThickness: 26 },
                    { label: 'Selesai', data: tren.selesai, backgroundColor: '#c9a227', borderRadius: 6, maxBarThickness: 26 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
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
                datasets: [{
                    data: distribusi.data,
                    backgroundColor: ['#f0b429', '#38bdf8', '#4f6ef7', '#22c55e', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 10 }, padding: 10 } } }
            }
        });
    })();
</script>
@endpush
