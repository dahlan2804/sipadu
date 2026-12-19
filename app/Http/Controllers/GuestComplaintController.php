<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuestComplaintRequest;
use App\Models\Category;
use App\Services\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuestComplaintController extends Controller
{
    public function __construct(private readonly ComplaintService $service)
    {
    }

    /**
     * Form pelaporan publik: mahasiswa dapat melapor tanpa membuat akun.
     */
    public function create(): View
    {
        return view('public.lapor', [
            'kategori' => Category::aktif()->get(),
        ]);
    }

    public function store(StoreGuestComplaintRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['email'] = strtolower(trim($data['email']));

        $complaint = $this->service->create(
            null,
            $data,
            $request->file('lampiran', []),
        );

        // Beri akses pelacakan pada sesi ini agar pelapor langsung melihat hasilnya.
        $tracked = (array) $request->session()->get('tracked_tickets', []);
        $tracked[$complaint->ticket_number] = now()->timestamp;
        $request->session()->put('tracked_tickets', $tracked);

        return redirect()
            ->route('tracking.result', $complaint->ticket_number)
            ->with('success', "Pengaduan terkirim tanpa akun. Simpan nomor tiket {$complaint->ticket_number} dan email Anda untuk melacak statusnya.");
    }
}
