<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['customer_name', 'customer_email', 'amount', 'payment_method', 'payment_status', 'payment_reference'];
    protected function casts(): array { return ['amount' => 'decimal:2']; }
}
