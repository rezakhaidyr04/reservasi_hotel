<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        // Force HTTPS when accessed via ngrok or production
        if (request()->header('X-Forwarded-Proto') === 'https' || 
            str_contains(request()->getHost(), 'ngrok')) {
            URL::forceScheme('https');
        }
    }
}
