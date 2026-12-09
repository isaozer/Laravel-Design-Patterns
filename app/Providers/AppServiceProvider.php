<?php

namespace App\Providers;

use App\Contracts\OrderRepositoryInterface;
use App\Repositories\EloquentOrderRepository;
use App\Models\Order;
use App\Observers\OrderObserver;
use App\Services\Payment\BankTransferPayment;
use App\Services\Payment\CreditCardPayment;
use App\Services\Payment\PaypalPayment;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);
        $this->app->tag([CreditCardPayment::class, PaypalPayment::class, BankTransferPayment::class], 'payment.strategies');
        $this->app->when(\App\Services\Payment\PaymentProcessor::class)
            ->needs('$strategies')->giveTagged('payment.strategies');
    }

    public function boot(): void { Order::observe(OrderObserver::class); }
}
