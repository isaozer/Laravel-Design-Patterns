<?php

namespace App\Services\Payment;

use App\Contracts\PaymentStrategy;

final class BankTransferPayment implements PaymentStrategy
{
    public function key(): string { return 'bank_transfer'; }
    public function label(): string { return 'Havale'; }
    public function pay(float $amount): PaymentResult
    {
        return new PaymentResult(true, 'BT-DEMO', number_format($amount, 2, ',', '.') . ' TL havale talebi oluşturuldu (demo).', 'pending');
    }
}

