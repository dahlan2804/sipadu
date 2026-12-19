@extends('layouts.dashboard')

@section('title', 'Log Aktivitas')
@section('page_title', 'Log Aktivitas Admin')
@section('page_subtitle', 'Jejak audit tindakan administratif di SIPADU')

@section('content')
    <div class="panel mb-4">
        <div class="panel-body">
            <form method="GET" action="{{ route('admin.activity.index') }}" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" for="search">Pencarian</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Aksi, deskripsi, atau nama admin">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="dari">Dari tanggal</label>
                    <input type="date" class="form-control" id="dari" name="dari" value="{{ $filters['dari'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="sampai">Sampai tanggal</label>
                    <input type="date" class="form-control" id="sampai" name="sampai" value="{{ $filters['sampai'] ?? '' }}">
                </div>
                <div class="col-md-1">
                    <button class="btn btn-navy w-100" type="submit"><i class="bi bi-funnel"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h6>Riwayat Aktivitas</h6>
            <span class="text-muted-2" style="font-size:.78rem">{{ $logs->total() }} catatan</span>
        </div>
        <div class="table-responsive">
            <table class="table table-sipadu align-middle">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Admin</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td style="font-size:.78rem;white-space:nowrap">
                                {{ $log->created_at->translatedFormat('d M Y') }}
                                <div class="text-muted-2" style="font-size:.72rem">{{ $log->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td style="font-size:.8rem">
                                <div class="fw-600">{{ $log->user?->name ?? 'Sistem' }}</div>
                                <div class="text-muted-2" style="font-size:.72rem">{{ $log->user?->roleLabel() }}</div>
                            </td>
                            <td>
                                <span class="badge-soft badge-secondary">{{ $log->aksi }}</span>
                            </td>
                            <td style="font-size:.8rem">{{ $log->deskripsi }}</td>
                            <td class="text-muted-2" style="font-size:.74rem">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted-2 py-5">Belum ada aktivitas tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $logs->links() }}</div>
    </div>
@endsection
