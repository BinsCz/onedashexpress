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
    return $user->id === Order::findOrFail($orderId)->user_id || $user->isAdmin();
});

Broadcast::channel('user.{userId}', function (User $user, int $userId) {
    return (int) $user->id === $userId;
});

Broadcast::channel('shop.{shopId}', function (User $user, int $shopId) {
    return $user->shop?->id === $shopId;
});

Broadcast::channel('rider.offers', function (User $user) {
    return $user->isRider();
});

Broadcast::channel('delivery.{deliveryId}', function (User $user, int $deliveryId) {
    $delivery = Delivery::findOrFail($deliveryId);
    return $user->id === $delivery->order->user_id || $user->isAdmin();
});
