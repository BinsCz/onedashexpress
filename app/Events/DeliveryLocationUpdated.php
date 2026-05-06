<?php

namespace App\Events;

use App\Models\Delivery;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class DeliveryLocationUpdated implements ShouldBroadcast
{
    public $delivery;

    public function __construct(Delivery $delivery)
    {
        $this->delivery = $delivery;
    }

    public function broadcastOn()
    {
        return [
            new PrivateChannel('delivery.' . $this->delivery->id),
            new PrivateChannel('order.' . $this->delivery->order_id),
        ];
    }

    public function broadcastAs()
    {
        return 'delivery.location-updated';
    }

    public function broadcastWith()
    {
        return [
            'delivery_id' => $this->delivery->id,
            'last_lat' => $this->delivery->last_lat,
            'last_lng' => $this->delivery->last_lng,
            'last_location_at' => optional($this->delivery->last_location_at)->toIso8601String(),
        ];
    }
}