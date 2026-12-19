<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreResponseRequest;
use App\Http\Requests\UpdateComplaintStatusRequest;
use App\Models\Category;
use App\Models\Complaint;
use App\Services\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function __construct(private readonly ComplaintService $service)
    {
    }

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'category', 'dari', 'sampai']);

        $complaints = Complaint::with(['category', 'user.mahasiswa'])
            ->filter($filters)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $ringkasan = Complaint::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.complaints.index', [
            'complaints' => $complaints,
            'kategori' => Category::orderBy('nama')->get(),
            'filters' => $filters,
            'ringkasan' => $ringkasan,
            'totalFilter' => $complaints->total(),
        ]);
    }

    public function show(Complaint $complaint): View
    {
        $complaint->load(['category', 'user.mahasiswa', 'attachments', 'responses.user', 'histories.user', 'rating', 'verifiedBy', 'handledBy']);

        return view('admin.complaints.show', [
            'complaint' => $complaint,
            'statuses' => Complaint::statusLabels(),
        ]);
    }

    public function verify(Request $request, Complaint $complaint): RedirectResponse
    {
        if ($complaint->status !== Complaint::STATUS_MENUNGGU) {
            return back()->with('error', 'Pengaduan ini sudah diverifikasi sebelumnya.');
        }

        $this->service->verify($complaint, $request->user(), $request->input('catatan'));

        return back()->with('success', "Pengaduan {$complaint->ticket_number} berhasil diverifikasi.");
    }

    public function updateStatus(UpdateComplaintStatusRequest $request, Complaint $complaint): RedirectResponse
    {
        $status = $request->validated('status');

        if ($complaint->isClosed()) {
            return back()->with('error', 'Pengaduan yang sudah selesai atau ditolak tidak dapat diubah statusnya.');
        }

        if ($status === Complaint::STATUS_DITOLAK) {
            $this->service->reject($complaint, $request->user(), (string) $request->validated('catatan'));
        } else {
            $this->service->changeStatus($complaint, $request->user(), $status, $request->validated('catatan'));
        }

        return back()->with('success', 'Status pengaduan berhasil diperbarui menjadi '.Complaint::STATUS_LABELS[$status].'.');
    }

    public function respond(StoreResponseRequest $request, Complaint $complaint): RedirectResponse
    {
        if ($complaint->isClosed()) {
            return back()->with('error', 'Pengaduan sudah ditutup. Buka kembali statusnya bila perlu menanggapi.');
        }

        $this->service->respond(
            $complaint,
            $request->user(),
            $request->validated('pesan'),
            $request->boolean('is_internal'),
        );

        return back()->with('success', 'Tanggapan berhasil dikirim.');
    }
}
