@php
    $map = [
        'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'class' => 'warning', 'icon' => 'bi-hourglass-split'],
        'sedang_ditinjau' => ['label' => 'Sedang Ditinjau', 'class' => 'info', 'icon' => 'bi-search'],
        'diproses' => ['label' => 'Diproses', 'class' => 'primary', 'icon' => 'bi-gear-wide-connected'],
        'selesai' => ['label' => 'Selesai', 'class' => 'success', 'icon' => 'bi-check2-circle'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'danger', 'icon' => 'bi-x-circle'],
    ];
    $status = $map[$status] ?? ['label' => ucfirst(str_replace('_', ' ', $status)), 'class' => 'secondary', 'icon' => 'bi-dot'];
@endphp
<span class="badge-soft badge-{{ $status['class'] }}">
    <i class="bi {{ $status['icon'] }}"></i>{{ $status['label'] }}
</span>
