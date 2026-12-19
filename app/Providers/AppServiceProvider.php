<?php

namespace App\Providers;

use App\Models\Complaint;
use App\Policies\ComplaintPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Aset (CSS/JS) mengikuti host yang dipakai pengunjung, sehingga
        // aplikasi tetap tampil normal saat dibuka dari perangkat lain di
        // jaringan lokal (mis. http://192.168.x.x/sipadu), bukan hanya localhost.
        if (! $this->app->runningInConsole()) {
            URL::useAssetOrigin(request()->root());
        }

        // Pagination Bootstrap 5
        Paginator::useBootstrapFive();

        // Nama bulan & tanggal dalam Bahasa Indonesia
        Carbon::setLocale('id');

        Gate::policy(Complaint::class, ComplaintPolicy::class);
    }
}
