<?php

namespace App\Providers;

use App\Services\GreetingService;
use Illuminate\Support\ServiceProvider;

class GreetingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // // bind() -> Creates NEW object every time.
        // $this->app->bind(GreetingService::class, GreetingService::class);
        // $this->app->when(GreetingService::class)
        //     ->needs('$default')
        //     ->give('Heyyy');

        // singleton() -> Create once and reuse same object.
        $this->app->singleton(GreetingService::class, /* singleton WITH CLOSURE */ function () {
            return new GreetingService('Heyyy');
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
