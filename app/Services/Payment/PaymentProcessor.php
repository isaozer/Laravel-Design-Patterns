<?php

namespace App\Services\Payment;

use App\Contracts\PaymentStrategy;
use InvalidArgumentException;

final class PaymentProcessor
{
    /** @var array<string, PaymentStrategy> */
    private array $strategies = [];

    /** @param iterable<PaymentStrategy> $strategies */
    public function __construct(iterable $strategies)
    {
        foreach ($strategies as $strategy) {
            $this->strategies[$strategy->key()] = $strategy;
        }
    }

    public function methods(): array
    {
        return array_map(fn (PaymentStrategy $s) => ['key' => $s->key(), 'label' => $s->label()], array_values($this->strategies));
    }

    public function process(string $method, float $amount): PaymentResult
    {
        $strategy = $this->strategies[$method] ?? throw new InvalidArgumentException('Desteklenmeyen ödeme yöntemi.');
        return $strategy->pay($amount);
    }
}
