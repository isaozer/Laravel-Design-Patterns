<?php

namespace App\Services\Payment;

use App\Contracts\PaymentStrategy;
use InvalidArgumentException;

final class CreditCardPayment implements PaymentStrategy
{
    public function key(): string { return 'credit_card'; }
    public function label(): string { return 'Kredi kartı'; }
    public function pay(float $amount): PaymentResult
    {
        return new PaymentResult(true, 'CC-DEMO', number_format($amount, 2, ',', '.') . ' TL kart ödemesi alındı (demo).');
    }
}
