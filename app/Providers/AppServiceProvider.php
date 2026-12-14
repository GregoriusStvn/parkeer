<?php

namespace App\Providers;

use Carbon\Carbon;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        $timezone = config('app.timezone') !== 'UTC' ? config('app.timezone') : 'Asia/Jakarta';
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);

        Carbon::setLocale('id');
    }
}
