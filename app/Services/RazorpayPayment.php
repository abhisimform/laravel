<?php

namespace App\Services;

use App\Contracts\PaymentGateway;

class RazorpayPayment implements PaymentGateway
{
    public function pay()
    {
        return "Razorpay Payment Success";
    }
}
