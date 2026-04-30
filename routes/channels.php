<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Order;
use App\Models\User;
use App\Models\Shop;
use App\Models\Delivery;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
*/

Broadcast::channel('order.{orderId}', function (User $user, int $orderId) {

    $order = Order::find($orderId);

    if (!$order) return false;

    return $user->isAdmin()
        || $user->id === $order->user_id
        || $user->id === $order->shop?->user_id;
});

Broadcast::channel('user.{userId}', function (User $user, int $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('shop.{shopId}', function (User $user, int $shopId) {
    return $user->shop?->id === (int) $shopId;
});

Broadcast::channel('rider.offers', function (User $user) {
    return $user->isRider();
});

/*
|--------------------------------------------------------------------------
| 🔥 FIXED DELIVERY CHANNEL (LIVE TRACKING CORE)
|--------------------------------------------------------------------------
*/

Broadcast::channel('delivery.{deliveryId}', function (User $user, int $deliveryId) {

    $delivery = Delivery::with('order')->find($deliveryId);

    if (!$delivery || !$delivery->order) {
        return false;
    }

    return $user->isAdmin()
        || $user->id === $delivery->rider_id
        || $user->id === $delivery->order->user_id;
});