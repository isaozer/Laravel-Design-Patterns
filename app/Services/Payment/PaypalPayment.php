<?php

namespace App\Services\Payment;

use App\Contracts\PaymentStrategy;

final class PaypalPayment implements PaymentStrategy
{
    public function key(): string { return 'paypal'; }
    public function label(): string { return 'PayPal'; }
    public function pay(float $amount): PaymentResult
    {
        return new PaymentResult(true, 'PP-DEMO', number_format($amount, 2, ',', '.') . ' TL PayPal ödemesi alındı (demo).');
    }
}
