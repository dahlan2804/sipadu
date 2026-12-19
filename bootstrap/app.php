<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => App\Http\Middleware\EnsureRole::class,
            'active' => App\Http\Middleware\EnsureAccountActive::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Tombol "Keluar" pada halaman yang sudah kedaluwarsa (cache/back browser HP)
        // tidak boleh menampilkan halaman 419 Page Expired. CSRF tetap ketat:
        // permintaan tanpa token valid TIDAK melogout siapa pun.
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            // Laravel memetakan TokenMismatchException menjadi HttpException 419.
            if ($e->getStatusCode() !== 419) {
                return null;
            }

            if (! $request->is('logout') && ! $request->is('sipadu/logout')) {
                return null;
            }

            Log::warning('Logout ditolak: token CSRF tidak valid.', [
                'user_id' => $request->user()?->id,
                'masih_login' => $request->user() !== null,
                'ip' => $request->ip(),
                'referer' => $request->headers->get('referer'),
                'sesi_id' => $request->hasSession() ? $request->session()->getId() : null,
                'cookie_sesi_ada' => $request->cookies->has((string) config('session.cookie')),
            ]);

            // Satu lompatan saja ke halaman yang merender flash. Layout publik tidak
            // merendernya, dan route('dashboard') masih me-redirect sekali lagi
            // sehingga pesan sudah kedaluwarsa sebelum tampil.
            $user = $request->user();

            return redirect()
                ->route($user ? $user->dashboardRoute() : 'login')
                ->with('error', 'Sesi halaman ini sudah kedaluwarsa, jadi permintaan keluar belum diproses. Muat ulang halaman, lalu tekan Keluar sekali lagi.');
        });
    })->create();
