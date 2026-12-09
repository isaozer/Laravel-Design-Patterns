<?php

namespace App\Http\Controllers;

use App\Contracts\OrderRepositoryInterface;
use App\Services\OrderService;
use App\Services\Payment\PaymentProcessor;
use Illuminate\Http\Request;

final class OrderController
{
    public function index(OrderRepositoryInterface $orders, PaymentProcessor $payments)
    {
        return view('orders.index', ['orders' => $orders->latest(), 'methods' => $payments->methods()]);
    }

    public function store(Request $request, OrderService $service)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:190'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'payment_method' => ['required', 'in:credit_card,paypal,bank_transfer'],
        ]);
        $order = $service->place($data);
        return redirect()->route('orders.index')->with('status', "Sipariş #{$order->id} kaydedildi. Onay e-postası log kanalına yazıldı.");
    }
}
