<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Facades\Mail;

final class OrderObserver
{
    public function created(Order $order): void
    {
        Mail::raw(
            "Merhaba {$order->customer_name}, #{$order->id} numaralı siparişiniz alındı. Ödeme durumu: {$order->payment_status}.",
            fn ($message) => $message->to($order->customer_email)->subject('Sipariş onayı')
        );
    }
}
