<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\MailService;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // EXAMPLE 2
        $this->app->when(MailService::class)
            ->needs('$apiKey')
            ->give('MY_SECRET_API_KEY');
    }

    public function boot(): void
    {
        Paginator::useTailwind();
    }
}
