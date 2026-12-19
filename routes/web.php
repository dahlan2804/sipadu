<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\GuestComplaintController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Pimpinan\DashboardController as PimpinanDashboardController;
use App\Http\Controllers\Pimpinan\ReportController as PimpinanReportController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/tentang', [LandingController::class, 'tentang'])->name('public.tentang');
Route::get('/alur-pengaduan', [LandingController::class, 'alur'])->name('public.alur');
Route::get('/statistik', [LandingController::class, 'statistik'])->name('public.statistik');
Route::get('/statistik/data', [LandingController::class, 'statistikJson'])->name('public.statistik.data');
Route::get('/kontak', [LandingController::class, 'kontak'])->name('public.kontak');

// Pelaporan tanpa akun (pelapor tamu)
Route::get('/lapor', [GuestComplaintController::class, 'create'])->name('public.report.create');
Route::post('/lapor', [GuestComplaintController::class, 'store'])
    ->middleware('throttle:6,10')
    ->name('public.report.store');

// Pelacakan pengaduan (nomor tiket + email pelapor)
Route::get('/lacak', [TrackingController::class, 'index'])->name('tracking.index');
Route::post('/lacak', [TrackingController::class, 'search'])->name('tracking.search');
Route::get('/lacak/{ticket}', [TrackingController::class, 'result'])->name('tracking.result');

// Penilaian kepuasan: terbuka untuk pelapor yang tiketnya sudah terverifikasi
// pada sesi pelacakan, tanpa memerlukan akun.
Route::post('/lacak/{ticket}/penilaian', [RatingController::class, 'store'])
    ->middleware('throttle:10,10')
    ->name('tracking.rating');

// Lampiran: diakses pemilik, admin, pimpinan, atau pelapor tamu yang tiketnya
// sudah terverifikasi pada sesi pelacakan.
Route::get('/lampiran/{attachment}', [AttachmentController::class, 'show'])->name('attachments.show');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Area terautentikasi (semua role)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->dashboardRoute());
    })->name('dashboard');

    Route::get('/ubah-password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/ubah-password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::patch('/notifikasi/{notification}/baca', [NotificationController::class, 'read'])->name('notifications.read');
});

/*
|--------------------------------------------------------------------------
| Dashboard Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')
    ->middleware(['auth', 'active', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/pengaduan', [AdminComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/pengaduan/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
        Route::post('/pengaduan/{complaint}/verifikasi', [AdminComplaintController::class, 'verify'])->name('complaints.verify');
        Route::patch('/pengaduan/{complaint}/status', [AdminComplaintController::class, 'updateStatus'])->name('complaints.status');
        Route::post('/pengaduan/{complaint}/tanggapan', [AdminComplaintController::class, 'respond'])->name('complaints.respond');

        Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/pdf', [AdminReportController::class, 'pdf'])->name('reports.pdf');
        Route::get('/laporan/excel', [AdminReportController::class, 'excel'])->name('reports.excel');

        Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('activity.index');
    });

/*
|--------------------------------------------------------------------------
| Dashboard Pimpinan
|--------------------------------------------------------------------------
*/

Route::prefix('pimpinan')->name('pimpinan.')
    ->middleware(['auth', 'active', 'role:pimpinan'])
    ->group(function () {
        Route::get('/dashboard', [PimpinanDashboardController::class, 'index'])->name('dashboard');

        Route::get('/laporan', [PimpinanReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/pdf', [PimpinanReportController::class, 'pdf'])->name('reports.pdf');
        Route::get('/laporan/excel', [PimpinanReportController::class, 'excel'])->name('reports.excel');
    });
