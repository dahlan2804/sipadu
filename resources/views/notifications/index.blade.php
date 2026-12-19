@extends('layouts.dashboard')

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')
@section('page_subtitle', 'Pemberitahuan perubahan status dan tanggapan pengaduan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="text-muted-2" style="font-size:.84rem">{{ $notifications->total() }} notifikasi</span>
        <form method="POST" action="{{ route('notifications.readAll') }}">
            @csrf
            @method('PATCH')
            <button class="btn btn-sm btn-outline-navy" type="submit"><i class="bi bi-check2-all me-1"></i>Tandai semua dibaca</button>
        </form>
    </div>

    <div class="panel">
        <div class="panel-body p-0">
            @forelse ($notifications as $notification)
                <div class="d-flex gap-3 p-3 {{ ! $loop->last ? 'border-bottom' : '' }}" style="{{ $notification->read_at ? '' : 'background:#fbfdff' }}">
                    <span style="width:40px;height:40px;border-radius:12px;background:{{ $notification->read_at ? '#eef2f9' : '#f7efcf' }};display:grid;place-items:center;flex-shrink:0">
                        <i class="bi {{ $notification->ikon }}"></i>
                    </span>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="fw-600" style="font-size:.88rem">{{ $notification->judul }}</span>
                            @unless ($notification->read_at)
                                <span class="badge-soft badge-warning" style="font-size:.64rem">Baru</span>
                            @endunless
                        </div>
                        <p class="text-muted-2 mb-1 mt-1" style="font-size:.84rem">{{ $notification->pesan }}</p>
                        <div class="text-muted-2" style="font-size:.72rem">{{ $notification->created_at->translatedFormat('d M Y, H:i') }} WIB</div>
                    </div>
                    <div class="flex-shrink-0">
                        <form method="POST" action="{{ route('notifications.read', $notification) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-outline-navy" type="submit">
                                {{ $notification->url ? 'Buka' : 'Tandai' }} <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-bell-slash fs-1 text-muted" style="opacity:.35"></i>
                    <h6 class="mt-3 mb-1">Belum ada notifikasi</h6>
                    <p class="text-muted-2 mb-0" style="font-size:.85rem">Anda akan menerima pemberitahuan saat status pengaduan berubah.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-3">{{ $notifications->links() }}</div>
@endsection
