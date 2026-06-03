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
        // Keeps your password minimum length requirement
        Password::defaults(function () {
            return Password::min(6);
        });

        // Forces all forms and links to use HTTPS when live on Railway
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}