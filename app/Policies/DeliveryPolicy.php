<?php

namespace App\Policies;

use App\Models\Delivery;
use App\Models\User;

class DeliveryPolicy
{
    public function view(User $user, Delivery $delivery): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isSeller()) {
            $shopOwnerId = $delivery->order?->shop?->user_id;

            return $shopOwnerId !== null && (int) $shopOwnerId === (int) $user->id;
        }

        if ($user->isRider()) {
            return (int) $delivery->rider_id === (int) $user->id;
        }

        // Customer can view their own order's delivery
        if ($user->isCustomer()) {
            return (int) $delivery->order?->user_id === (int) $user->id;
        }

        return false;
    }

    public function update(User $user, Delivery $delivery): bool
    {
        return $this->view($user, $delivery);
    }
}
