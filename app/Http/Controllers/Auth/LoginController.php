<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan login. Coba lagi dalam '.RateLimiter::availableIn($throttleKey).' detik.',
            ]);
        }

        if (! Auth::attempt([...$credentials, 'is_active' => true], $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 300);

            throw ValidationException::withMessages([
                'email' => 'Email atau password salah, atau akun Anda sedang dinonaktifkan.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $user = $request->user();

        if ($user->hasRole('admin', 'pimpinan')) {
            ActivityLogger::record('Login', "{$user->roleLabel()} {$user->name} masuk ke sistem.");
        }

        return redirect()
            ->intended(route($user->dashboardRoute()))
            ->with('success', 'Selamat datang kembali, '.$user->name.'!');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $userId = $request->user()?->id;

        try {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
        } catch (\Throwable $e) {
            Log::error('Logout gagal: '.$e->getMessage(), [
                'user_id' => $userId,
                'ip' => $request->ip(),
                'exception' => $e,
            ]);

            return redirect()
                ->route('home')
                ->with('error', 'Gagal keluar dari sistem. Muat ulang halaman, lalu tekan Keluar sekali lagi.');
        }

        Log::info('Logout berhasil.', ['user_id' => $userId, 'ip' => $request->ip()]);

        return redirect()->route('home')->with('success', 'Anda telah keluar dari sistem.');
    }
}
