<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesReports;
use App\Http\Controllers\Controller;
use App\Services\XlsxExporter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    use HandlesReports;

    public function index(Request $request): View
    {
        $query = $this->reportQuery($request);

        return view('admin.reports.index', [
            'complaints' => $query->paginate(15)->withQueryString(),
            'summary' => $this->reportSummary($this->reportQuery($request)),
            'kategori' => $this->categories(),
            'filters' => $this->reportFilters($request),
            'filterLabel' => $this->filterLabel($request),
        ]);
    }

    public function pdf(Request $request)
    {
        $complaints = $this->reportQuery($request)->get();
        $summary = $this->reportSummary($this->reportQuery($request));

        $pdf = Pdf::loadView('reports.pdf', [
            'title' => 'Laporan Pengaduan Mahasiswa',
            'summary' => $summary,
            'rows' => $this->reportRows($complaints),
            'headers' => $this->reportHeaders(),
            'filterLabel' => $this->filterLabel($request),
            'generatedBy' => $request->user()->name,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pengaduan-'.now()->format('Ymd-His').'.pdf');
    }

    public function excel(Request $request, XlsxExporter $exporter): BinaryFileResponse
    {
        $complaints = $this->reportQuery($request)->get();

        $path = $exporter->build(
            'Laporan Pengaduan',
            $this->reportHeaders(),
            $this->reportRows($complaints),
        );

        return response()
            ->download($path, 'laporan-pengaduan-'.Str::slug(now()->format('Ymd-His')).'.xlsx')
            ->deleteFileAfterSend(true);
    }
}
