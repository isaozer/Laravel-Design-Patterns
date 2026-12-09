<?php

namespace App\Contracts;

use App\Services\Payment\PaymentResult;

interface PaymentStrategy
{
    public function key(): string;
    public function label(): string;
    public function pay(float $amount): PaymentResult;
}
