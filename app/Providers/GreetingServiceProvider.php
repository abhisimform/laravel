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

        // Why closure useful?

        // Suppose service has dependencies/config:

        // $this->app->singleton(
        //     PaymentService::class,
        //     function ($app) {
        //         return new StripeService(
        //             $app->make(Logger::class),
        //             config('services.stripe.key')
        //         );
        //     }
        // );
    }


// What do arguments mean?

// This is critical.

// $this->app->bind(
//     A::class,
//     B::class
// );

// Means:

// “Whenever someone asks for A,
// give them B.”





    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
