<?php

namespace App\Http\Controllers;

use App\Models\ComplaintAttachment;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    /**
     * Menyajikan lampiran pengaduan hanya untuk pemilik pengaduan,
     * admin, dan pimpinan kampus. Berkas disimpan di disk privat.
     */
    public function show(Request $request, ComplaintAttachment $attachment): StreamedResponse
    {
        $complaint = $attachment->complaint;
        $user = $request->user();

        abort_unless($complaint, 404);

        // Pelapor tanpa akun memperoleh akses selama tiketnya terverifikasi pada sesi ini.
        $trackedTickets = (array) $request->session()->get('tracked_tickets', []);
        $isTrackedGuest = array_key_exists($complaint->ticket_number, $trackedTickets);

        $allowed = $isTrackedGuest || ($user && (
            $user->isAdmin()
            || $user->isPimpinan()
            || $complaint->user_id === $user->id
        ));

        abort_unless($allowed, 403, 'Anda tidak berhak mengakses lampiran ini.');

        return $attachment->response();
    }
}
