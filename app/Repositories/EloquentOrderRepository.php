<?php

namespace App\Repositories;

use App\Contracts\OrderRepositoryInterface;
use App\Models\Order;
use Illuminate\Support\Collection;

final class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function create(array $attributes): Order { return Order::create($attributes); }
    public function latest(): Collection { return Order::query()->latest()->get(); }
}
