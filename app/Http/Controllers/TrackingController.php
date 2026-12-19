<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TrackingController extends Controller
{
    /**
     * Form pelacakan publik. Mahasiswa harus memasukkan nomor tiket
     * dan email yang terdaftar agar data tidak bocor ke pihak lain.
     */
    public function index(Request $request): View
    {
        $tracked = $request->session()->get('tracked_tickets', []);

        return view('public.lacak', [
            'tracked' => collect($tracked)->keys(),
        ]);
    }

    public function search(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ticket_number' => ['required', 'string', 'max:30'],
            'email' => ['required', 'string', 'email', 'max:150'],
        ], [
            'ticket_number.required' => 'Nomor tiket wajib diisi.',
            'email.required' => 'Email pelapor wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $key = 'track|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 10)) {
            throw ValidationException::withMessages([
                'ticket_number' => 'Terlalu banyak percobaan pelacakan. Silakan coba beberapa saat lagi.',
            ]);
        }

        RateLimiter::hit($key, 120);

        $email = strtolower(trim($data['email']));

        $complaint = Complaint::where('ticket_number', strtoupper(trim($data['ticket_number'])))
            ->where(function ($query) use ($email) {
                $query->whereHas('user', fn ($q) => $q->where('email', $email))
                    ->orWhere('reporter_email', $email);
            })
            ->first();

        if (! $complaint) {
            throw ValidationException::withMessages([
                'ticket_number' => 'Pengaduan tidak ditemukan. Periksa kembali nomor tiket dan email Anda.',
            ]);
        }

        $tracked = (array) $request->session()->get('tracked_tickets', []);
        $tracked[$complaint->ticket_number] = now()->timestamp;
        $request->session()->put('tracked_tickets', $tracked);

        return redirect()
            ->route('tracking.result', $complaint->ticket_number)
            ->with('success', 'Pengaduan ditemukan.');
    }

    public function result(Request $request, string $ticket): View
    {
        $tracked = (array) $request->session()->get('tracked_tickets', []);

        abort_unless(array_key_exists(strtoupper($ticket), $tracked), 403, 'Silakan verifikasi nomor tiket terlebih dahulu.');

        $complaint = Complaint::with(['category', 'attachments', 'responses.user', 'histories', 'rating'])
            ->where('ticket_number', strtoupper($ticket))
            ->firstOrFail();

        return view('public.lacak-hasil', [
            'complaint' => $complaint,
        ]);
    }
}
