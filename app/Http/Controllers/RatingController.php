<?php

namespace App\Http\Controllers;

use App\Http\Requests\RatingRequest;
use App\Models\Complaint;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;

class RatingController extends Controller
{
    /**
     * Menyimpan penilaian kepuasan dari pelapor yang tiketnya sudah
     * terverifikasi pada sesi pelacakan (tanpa memerlukan akun).
     */
    public function store(RatingRequest $request, string $ticket): RedirectResponse
    {
        $complaint = Complaint::where('ticket_number', strtoupper($ticket))->firstOrFail();

        $result = redirect()->route('tracking.result', $complaint->ticket_number);

        if ($complaint->status !== Complaint::STATUS_SELESAI) {
            return $result->with('error', 'Penilaian hanya dapat diberikan untuk pengaduan yang sudah selesai.');
        }

        if ($complaint->rating()->exists()) {
            return $result->with('error', 'Penilaian untuk pengaduan ini sudah pernah dikirim.');
        }

        $complaint->rating()->create([
            'user_id' => $complaint->user_id,
            'nilai' => (int) $request->validated('nilai'),
            'komentar' => $request->validated('komentar'),
        ]);

        ActivityLogger::record(
            'Penilaian pengaduan',
            "Pelapor memberikan nilai {$request->validated('nilai')} untuk pengaduan {$complaint->ticket_number}.",
            $complaint,
        );

        return $result->with('success', 'Terima kasih! Penilaian Anda sudah tersimpan.');
    }
}
