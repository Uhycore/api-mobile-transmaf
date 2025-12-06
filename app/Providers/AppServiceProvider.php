<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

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
    public function boot()
    {
        // Route untuk API
        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));

        // Route untuk Web
        Route::middleware('web')
            ->group(base_path('routes/web.php'));
    }
}
