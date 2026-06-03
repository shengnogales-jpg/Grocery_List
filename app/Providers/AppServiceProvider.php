<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\URL; // <-- Added this to handle secure links

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

   public function boot(): void
    {
        Password::defaults(function () {
            return Password::min(6);
        });

        if (config('app.env') === 'production') {
            // This forces all generated routes, assets, and forms to use HTTPS
            URL::forceScheme('https');
            
            // This forces the absolute root URL to match your live domain exactly
            URL::forceRootUrl(config('app.url'));
        }
    }
}