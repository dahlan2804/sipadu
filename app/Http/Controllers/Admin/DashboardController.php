<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly ReportService $reports)
    {
    }

    public function index(Request $request): View
    {
        return view('admin.dashboard', [
            'ringkasan' => $this->reports->ringkasan(),
            'kategoriStats' => $this->reports->perKategori()->take(8),
            'tren' => $this->reports->tren(6),
            'distribusi' => $this->reports->distribusiStatus(),
            'terbaru' => Complaint::with(['category', 'user.mahasiswa'])->latest()->take(6)->get(),
            'perluVerifikasi' => Complaint::with(['category', 'user.mahasiswa'])
                ->where('status', Complaint::STATUS_MENUNGGU)
                ->oldest()
                ->take(5)
                ->get(),
            'aktivitas' => \App\Models\ActivityLog::with('user')->latest()->take(6)->get(),
        ]);
    }
}
