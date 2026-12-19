@if (session('success'))
    <div class="alert alert-success d-flex align-items-start gap-2 border-0 shadow-sm" role="alert" data-auto-dismiss style="border-radius:14px;background:#e9f9f0;color:#0d6b3f">
        <i class="bi bi-check-circle-fill mt-1"></i>
        <div class="flex-grow-1">{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger d-flex align-items-start gap-2 border-0 shadow-sm" role="alert" data-auto-dismiss style="border-radius:14px;background:#fdecec;color:#a11616">
        <i class="bi bi-exclamation-triangle-fill mt-1"></i>
        <div class="flex-grow-1">{{ session('error') }}</div>
    </div>
@endif

@if (session('info'))
    <div class="alert alert-info d-flex align-items-start gap-2 border-0 shadow-sm" role="alert" data-auto-dismiss style="border-radius:14px;background:#e8f3ff;color:#0b4f8a">
        <i class="bi bi-info-circle-fill mt-1"></i>
        <div class="flex-grow-1">{{ session('info') }}</div>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm" role="alert" style="border-radius:14px;background:#fdecec;color:#a11616">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-octagon-fill mt-1"></i>
            <div class="flex-grow-1">
                <strong class="d-block mb-1">Periksa kembali data yang Anda isi:</strong>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
