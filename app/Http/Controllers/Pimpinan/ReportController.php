<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Concerns\HandlesReports;
use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Services\XlsxExporter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    use HandlesReports;

    public function __construct(private readonly ReportService $reports)
    {
    }

    public function index(Request $request): View
    {
        return view('pimpinan.reports.index', [
            'complaints' => $this->reportQuery($request)->paginate(15)->withQueryString(),
            'summary' => $this->reportSummary($this->reportQuery($request)),
            'kategori' => $this->categories(),
            'kategoriStats' => $this->reports->perKategori(),
            'filters' => $this->reportFilters($request),
            'filterLabel' => $this->filterLabel($request),
        ]);
    }

    public function pdf(Request $request)
    {
        $complaints = $this->reportQuery($request)->get();
        $summary = $this->reportSummary($this->reportQuery($request));

        $pdf = Pdf::loadView('reports.pdf', [
            'title' => 'Laporan Kinerja Penanganan Pengaduan',
            'summary' => $summary,
            'rows' => $this->reportRows($complaints),
            'headers' => $this->reportHeaders(),
            'filterLabel' => $this->filterLabel($request),
            'generatedBy' => $request->user()->name,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kinerja-'.now()->format('Ymd-His').'.pdf');
    }

    public function excel(Request $request, XlsxExporter $exporter): BinaryFileResponse
    {
        $complaints = $this->reportQuery($request)->get();

        $path = $exporter->build(
            'Kinerja Pengaduan',
            $this->reportHeaders(),
            $this->reportRows($complaints),
        );

        return response()
            ->download($path, 'laporan-kinerja-'.now()->format('YmdHis').'.xlsx')
            ->deleteFileAfterSend(true);
    }
}
