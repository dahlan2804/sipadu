<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __construct(private readonly ReportService $reports)
    {
    }

    public function index(): View
    {
        return view('public.home', [
            'statistik' => $this->reports->statistikPublik(),
            'kategori' => Category::aktif()->withCount('complaints')->get(),
            'tren' => $this->reports->tren(6),
            'distribusi' => $this->reports->distribusiStatus(),
        ]);
    }

    public function tentang(): View
    {
        return view('public.tentang', [
            'statistik' => $this->reports->statistikPublik(),
        ]);
    }

    public function alur(): View
    {
        return view('public.alur');
    }

    public function statistik(): View
    {
        return view('public.statistik', [
            'statistik' => $this->reports->statistikPublik(),
            'kategoriStats' => $this->reports->perKategori(),
            'tren' => $this->reports->tren(6),
            'distribusi' => $this->reports->distribusiStatus(),
        ]);
    }

    public function kontak(): View
    {
        return view('public.kontak');
    }

    /**
     * Endpoint JSON ringan untuk grafik statistik publik.
     */
    public function statistikJson(Request $request): JsonResponse
    {
        $key = 'statistik-json|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 30)) {
            return response()->json(['message' => 'Terlalu banyak permintaan.'], 429);
        }

        RateLimiter::hit($key, 60);

        return response()->json([
            'tren' => $this->reports->tren(6),
            'distribusi' => $this->reports->distribusiStatus(),
        ]);
    }
}
