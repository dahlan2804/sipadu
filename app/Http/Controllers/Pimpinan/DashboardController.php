<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Rating;
use App\Services\ReportService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly ReportService $reports)
    {
    }

    public function index(): View
    {
        $ringkasan = $this->reports->ringkasan();

        return view('pimpinan.dashboard', [
            'ringkasan' => $ringkasan,
            'kategoriStats' => $this->reports->perKategori()->take(8),
            'kinerja' => $this->reports->kinerja()->take(6),
            'tren' => $this->reports->tren(6),
            'distribusi' => $this->reports->distribusiStatus(),
            'terbaruSelesai' => Complaint::with(['category'])
                ->where('status', Complaint::STATUS_SELESAI)
                ->latest('selesai_at')
                ->take(5)
                ->get(),
            'ratingTerbaru' => Rating::with('complaint')->latest()->take(4)->get(),
            'rataRating' => round((float) Rating::avg('nilai'), 1),
        ]);
    }
}
