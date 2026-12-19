<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Rating;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

trait HandlesReports
{
    protected function reportFilters(Request $request): array
    {
        return $request->only(['search', 'status', 'category', 'dari', 'sampai']);
    }

    protected function reportQuery(Request $request): Builder
    {
        return Complaint::query()
            ->with(['category', 'user.mahasiswa'])
            ->filter($this->reportFilters($request))
            ->latest();
    }

    /**
     * Ringkasan angka untuk laporan yang sedang difilter.
     */
    protected function reportSummary(Builder $query): array
    {
        $base = clone $query;

        $counts = (clone $base)
            ->reorder()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $total = (int) $counts->sum();
        $selesai = (int) ($counts[Complaint::STATUS_SELESAI] ?? 0);
        $ditolak = (int) ($counts[Complaint::STATUS_DITOLAK] ?? 0);

        return [
            'total' => $total,
            'selesai' => $selesai,
            'ditolak' => $ditolak,
            'berjalan' => $total - $selesai - $ditolak,
            'menunggu' => (int) ($counts[Complaint::STATUS_MENUNGGU] ?? 0),
            'persentase' => $total > 0 ? round(($selesai / $total) * 100, 1) : 0.0,
            'rata_hari' => round((float) (clone $base)->reorder()
                ->where('status', Complaint::STATUS_SELESAI)
                ->whereNotNull('selesai_at')
                ->selectRaw('AVG(DATEDIFF(selesai_at, created_at)) as rata')
                ->value('rata'), 1),
            'rata_rating' => round((float) Rating::whereIn(
                'complaint_id',
                (clone $base)->reorder()->select('complaints.id'),
            )->avg('nilai'), 1),
        ];
    }

    /**
     * Baris data untuk ekspor Excel/PDF.
     *
     * @return array<int, array<int, mixed>>
     */
    protected function reportRows(Collection $complaints): array
    {
        return $complaints->map(fn (Complaint $complaint, int $index) => [
            $index + 1,
            $complaint->ticket_number,
            $complaint->created_at->format('d/m/Y'),
            $complaint->judul,
            $complaint->category?->nama,
            $complaint->pelaporNama(),
            $complaint->statusLabel(),
            $complaint->selesai_at?->format('d/m/Y') ?? '-',
            $complaint->durasiPenyelesaianHari() !== null ? $complaint->durasiPenyelesaianHari().' hari' : '-',
            $complaint->rating?->nilai ? $complaint->rating->nilai.'/5' : '-',
        ])->all();
    }

    protected function reportHeaders(): array
    {
        return [
            'No',
            'No. Tiket',
            'Tanggal Masuk',
            'Judul Pengaduan',
            'Kategori',
            'Pelapor',
            'Status',
            'Tanggal Selesai',
            'Durasi',
            'Rating',
        ];
    }

    protected function categories(): Collection
    {
        return Category::orderBy('nama')->get();
    }

    protected function filterLabel(Request $request): string
    {
        $parts = [];

        if ($request->filled('dari') || $request->filled('sampai')) {
            $parts[] = 'Periode '.($request->input('dari') ?: 'awal').' s.d. '.($request->input('sampai') ?: 'sekarang');
        }

        if ($request->filled('status')) {
            $parts[] = 'Status: '.(Complaint::STATUS_LABELS[$request->input('status')] ?? $request->input('status'));
        }

        if ($request->filled('category')) {
            $parts[] = 'Kategori: '.(Category::find($request->input('category'))?->nama ?? '-');
        }

        return $parts ? implode(' • ', $parts) : 'Semua pengaduan';
    }
}
