<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Catch N+1 queries early during development and tests.
        Model::preventLazyLoading(! $this->app->isProduction());

        Carbon::setLocale(config('app.locale', 'de'));
    }
}
