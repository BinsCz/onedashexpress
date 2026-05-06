<?php

namespace App\Observers;

use App\Models\Order;
use App\Notifications\OrderStatusChanged;

class OrderObserver
{
    public function updated(Order $order)
    {
        if ($order->isDirty('status')) {
            $order->customer->notify(new OrderStatusChanged($order));
        }
    }
}
