<?php

namespace App\Providers;

use App\Models\Reservasi;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('admin.partials.sidebar', function (ViewInstance $view): void {
            $view->with('reservationNotificationCount', Reservasi::query()
                ->whereIn('status_reservasi', ['Menunggu DP', 'Menunggu Verifikasi'])
                ->count());
        });
    }
}
