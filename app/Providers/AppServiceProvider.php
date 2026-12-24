<?php

namespace App\Providers;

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
        // Force HTTPS only in production (Render / any HTTPS proxy)
        // or when the current request is already HTTPS.
        if (app()->environment('production') || request()->isSecure()) {
            URL::forceScheme('https');
        }

        // Force root URL (uses APP_URL)
        if ($rootUrl = config('app.url')) {
            URL::forceRootUrl($rootUrl);
        }
    }
}