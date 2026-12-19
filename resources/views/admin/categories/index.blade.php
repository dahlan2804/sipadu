@extends('layouts.dashboard')

@section('title', 'Kategori Pengaduan')
@section('page_title', 'Kategori Pengaduan')
@section('page_subtitle', 'Kelola kanal kategori yang tersedia untuk mahasiswa')

@section('content')
    @php
        $icons = ['bi-tag', 'bi-mortarboard', 'bi-person-badge', 'bi-building', 'bi-cash-coin', 'bi-tree', 'bi-people', 'bi-pc-display', 'bi-shield-exclamation', 'bi-chat-square-text', 'bi-three-dots'];
    @endphp

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h6>Daftar Kategori</h6>
                        <span class="text-muted-2" style="font-size:.76rem">{{ $categories->count() }} kategori • {{ $totalPengaduan }} pengaduan</span>
                    </div>
                    <form method="GET" action="{{ route('admin.categories.index') }}" class="d-flex gap-2">
                        <input type="text" class="form-control form-control-sm" name="search" value="{{ request('search') }}" placeholder="Cari kategori">
                        <button class="btn btn-sm btn-outline-navy" type="submit"><i class="bi bi-search"></i></button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-sipadu align-middle">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th class="text-center">Pengaduan</th>
                                <th class="text-center">Urutan</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="icon-circle" style="width:36px;height:36px;font-size:.9rem;border-radius:10px">
                                                <i class="bi {{ $category->ikon }}"></i>
                                            </span>
                                            <div>
                                                <div class="fw-600" style="font-size:.85rem">{{ $category->nama }}</div>
                                                <div class="text-muted-2" style="font-size:.72rem">{{ Str::limit($category->deskripsi, 60) ?: 'Tanpa deskripsi' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">{{ $category->complaints_count }}</td>
                                    <td class="text-center">{{ $category->urutan }}</td>
                                    <td class="text-center">
                                        @if ($category->is_active)
                                            <span class="badge-soft badge-success">Aktif</span>
                                        @else
                                            <span class="badge-soft badge-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex gap-1 justify-content-end">
                                            <button class="btn btn-sm btn-outline-navy" data-bs-toggle="modal" data-bs-target="#editCategory{{ $category->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                                  data-confirm="Hapus kategori {{ $category->nama }}?">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-ghost text-danger" type="submit"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Modal edit --}}
                                <div class="modal fade" id="editCategory{{ $category->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form class="modal-content border-0" method="POST" action="{{ route('admin.categories.update', $category) }}" style="border-radius:18px">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header border-0 pb-0">
                                                <h6 class="modal-title">Ubah Kategori</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Nama Kategori</label>
                                                    <input type="text" class="form-control" name="nama" value="{{ $category->nama }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Deskripsi</label>
                                                    <textarea class="form-control" name="deskripsi" rows="2">{{ $category->deskripsi }}</textarea>
                                                </div>
                                                <div class="row g-3">
                                                    <div class="col-7">
                                                        <label class="form-label">Ikon</label>
                                                        <select class="form-select" name="ikon">
                                                            @foreach ($icons as $icon)
                                                                <option value="{{ $icon }}" @selected($category->ikon === $icon)>{{ $icon }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-5">
                                                        <label class="form-label">Urutan</label>
                                                        <input type="number" class="form-control" name="urutan" value="{{ $category->urutan }}" min="0" max="99">
                                                    </div>
                                                </div>
                                                <div class="form-check mt-3">
                                                    <input type="hidden" name="is_active" value="0">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="active{{ $category->id }}" value="1" @checked($category->is_active)>
                                                    <label class="form-check-label" for="active{{ $category->id }}" style="font-size:.85rem">Kategori aktif</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-navy">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted-2 py-4">Belum ada kategori.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="panel">
                <div class="panel-header"><h6><i class="bi bi-plus-circle me-2 text-gold"></i>Tambah Kategori</h6></div>
                <div class="panel-body">
                    <form method="POST" action="{{ route('admin.categories.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="nama">Nama Kategori</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="deskripsi">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="2" placeholder="Penjelasan singkat kategori">{{ old('deskripsi') }}</textarea>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-7">
                                <label class="form-label" for="ikon">Ikon</label>
                                <select class="form-select" id="ikon" name="ikon">
                                    @foreach ($icons as $icon)
                                        <option value="{{ $icon }}" @selected(old('ikon') === $icon)>{{ $icon }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-5">
                                <label class="form-label" for="urutan">Urutan</label>
                                <input type="number" class="form-control" id="urutan" name="urutan" value="{{ old('urutan', 0) }}" min="0" max="99">
                            </div>
                        </div>
                        <div class="form-check mb-3">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                            <label class="form-check-label" for="is_active" style="font-size:.85rem">Langsung aktifkan</label>
                        </div>
                        <button class="btn btn-navy w-100" type="submit"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</button>
                    </form>

                    <div class="mt-3 p-2" style="background:#f7f9fd;border-radius:10px;font-size:.76rem;color:#64748b">
                        <i class="bi bi-info-circle me-1"></i>
                        Kategori yang sudah memiliki pengaduan tidak dapat dihapus — nonaktifkan agar tidak muncul di formulir.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
