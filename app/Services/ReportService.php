<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Rating;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Ringkasan angka utama pengaduan.
     */
    public function ringkasan(): array
    {
        $counts = Complaint::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $total = (int) $counts->sum();
        $selesai = (int) ($counts[Complaint::STATUS_SELESAI] ?? 0);
        $ditolak = (int) ($counts[Complaint::STATUS_DITOLAK] ?? 0);

        $selesaiQuery = Complaint::where('status', Complaint::STATUS_SELESAI)->whereNotNull('selesai_at');

        return [
            'total' => $total,
            'menunggu' => (int) ($counts[Complaint::STATUS_MENUNGGU] ?? 0),
            'ditinjau' => (int) ($counts[Complaint::STATUS_DITINJAU] ?? 0),
            'diproses' => (int) ($counts[Complaint::STATUS_DIPROSES] ?? 0),
            'selesai' => $selesai,
            'ditolak' => $ditolak,
            'belum_selesai' => $total - $selesai - $ditolak,
            'persentase_selesai' => $total > 0 ? round(($selesai / $total) * 100, 1) : 0.0,
            'persentase_ditolak' => $total > 0 ? round(($ditolak / $total) * 100, 1) : 0.0,
            // Dihitung di PHP agar tidak bergantung pada fungsi tanggal MySQL,
            // sehingga kueri tetap berjalan di driver lain (mis. SQLite saat pengujian).
            'rata_rata_hari' => round((float) $selesaiQuery
                ->get(['created_at', 'selesai_at'])
                ->avg(fn ($item) => $item->created_at->copy()->startOfDay()->diffInDays($item->selesai_at->copy()->startOfDay())), 1),
            'rata_rating' => round((float) Rating::avg('nilai'), 1),
            'total_rating' => Rating::count(),
            'hari_ini' => Complaint::whereDate('created_at', Carbon::today())->count(),
            'bulan_ini' => Complaint::whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', Carbon::now()->month)
                ->count(),
        ];
    }

    /**
     * Rekap pengaduan per kategori.
     */
    public function perKategori(): Collection
    {
        $rataHari = Complaint::query()
            ->whereNotNull('selesai_at')
            ->get(['category_id', 'created_at', 'selesai_at'])
            ->groupBy('category_id')
            ->map(fn ($items) => round((float) $items->avg(
                fn ($item) => $item->created_at->copy()->startOfDay()->diffInDays($item->selesai_at->copy()->startOfDay())
            ), 1));

        return Category::query()
            ->leftJoin('complaints', 'complaints.category_id', '=', 'categories.id')
            ->groupBy('categories.id', 'categories.nama')
            ->select([
                'categories.id',
                'categories.nama',
                DB::raw('COUNT(complaints.id) as total'),
                DB::raw('SUM(CASE WHEN complaints.status = "selesai" THEN 1 ELSE 0 END) as selesai'),
                DB::raw('SUM(CASE WHEN complaints.status IN ("menunggu_verifikasi","sedang_ditinjau","diproses") THEN 1 ELSE 0 END) as berjalan'),
            ])
            ->orderByDesc('total')
            ->get()
            ->map(function ($row) use ($rataHari) {
                $row->persentase = $row->total > 0 ? round(($row->selesai / $row->total) * 100, 1) : 0.0;
                $row->rata_hari = $rataHari[$row->id] ?? 0;

                return $row;
            });
    }

    /**
     * Tren pengaduan masuk dan selesai beberapa bulan terakhir.
     */
    public function tren(int $bulan = 6): array
    {
        $start = Carbon::now()->startOfMonth()->subMonths($bulan - 1);

        $labels = [];
        $dataMasuk = [];
        $dataSelesai = [];

        // Hitung per rentang bulan (portabel di MySQL maupun SQLite).
        for ($i = 0; $i < $bulan; $i++) {
            $cursor = $start->copy()->addMonths($i);
            $akhir = $cursor->copy()->endOfMonth();

            $labels[] = $cursor->translatedFormat('M Y');
            $dataMasuk[] = Complaint::query()
                ->whereBetween('created_at', [$cursor, $akhir])
                ->count();
            $dataSelesai[] = Complaint::query()
                ->whereNotNull('selesai_at')
                ->whereBetween('selesai_at', [$cursor, $akhir])
                ->count();
        }

        return [
            'labels' => $labels,
            'masuk' => $dataMasuk,
            'selesai' => $dataSelesai,
        ];
    }

    /**
     * Distribusi status untuk grafik donut.
     */
    public function distribusiStatus(): array
    {
        $counts = Complaint::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $labels = [];
        $data = [];

        foreach (Complaint::STATUS_LABELS as $status => $label) {
            $labels[] = $label;
            $data[] = (int) ($counts[$status] ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Kinerja penanganan per kategori (untuk dashboard pimpinan).
     */
    public function kinerja(): Collection
    {
        return $this->perKategori()
            ->filter(fn ($row) => $row->total > 0)
            ->values();
    }

    /**
     * Statistik aman untuk halaman publik (tanpa data pribadi).
     */
    public function statistikPublik(): array
    {
        $ringkasan = $this->ringkasan();

        return [
            'total' => $ringkasan['total'],
            'selesai' => $ringkasan['selesai'],
            'diproses' => $ringkasan['diproses'] + $ringkasan['ditinjau'],
            'persentase' => $ringkasan['persentase_selesai'],
            'kategori' => Category::where('is_active', true)->count(),
            'rata_rating' => $ringkasan['rata_rating'],
            'rata_hari' => $ringkasan['rata_rata_hari'],
            'bulan_ini' => $ringkasan['bulan_ini'],
        ];
    }
}
