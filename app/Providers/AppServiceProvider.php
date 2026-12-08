<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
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
        // Older MySQL index limit (utf8mb4).
        Schema::defaultStringLength(191);

        // The host terminates HTTPS in front of PHP: build every link in https.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
