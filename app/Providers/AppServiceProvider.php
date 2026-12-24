<?php

namespace App\Providers;

use App\Services\RentalSettings;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Pengaturan rental tersedia di semua view sebagai $rentalSettings.
        View::composer('*', function ($view) {
            $view->with('rentalSettings', app(RentalSettings::class)->all());
        });
    }
}
