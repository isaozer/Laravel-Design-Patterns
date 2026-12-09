<?php

namespace App\Services;

use App\Contracts\OrderRepositoryInterface;
use App\Services\Payment\PaymentProcessor;
use Illuminate\Support\Facades\DB;

final class OrderService
{
    public function __construct(private OrderRepositoryInterface $orders, private PaymentProcessor $payments) {}

    public function place(array $data)
    {
        return DB::transaction(function () use ($data) {
            $result = $this->payments->process($data['payment_method'], (float) $data['amount']);
            return $this->orders->create([
                ...$data,
                'payment_status' => $result->status,
                'payment_reference' => $result->reference,
            ]);
        });
    }
}



