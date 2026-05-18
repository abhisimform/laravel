<?php

namespace App\Providers;

use App\Contracts\PaymentGateway;
use App\Http\Controllers\Payment\AdminPaymentController;
use App\Http\Controllers\Payment\UserPaymentController;
use App\Services\RazorpayPayment;
use App\Services\StripePayment;
use Illuminate\Support\ServiceProvider;

class PaymentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // EXAMPLE 1
        $this->app->when(AdminPaymentController::class)
        ->needs(PaymentGateway::class)
        ->give(RazorpayPayment::class);
        
        $this->app->when(UserPaymentController::class)
        ->needs(PaymentGateway::class)
        ->give(StripePayment::class);
    }

    public function boot(): void
    {
        //
    }
}
