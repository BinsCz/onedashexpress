<?php

namespace App\Events;

use App\Models\Delivery;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeliveryLocationUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Delivery $delivery;

    public function __construct(Delivery $delivery)
    {
        $this->delivery = $delivery->load(['order', 'rider']);
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('order.' . $this->delivery->order_id),
            new PrivateChannel('delivery.' . $this->delivery->id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'delivery_id' => $this->delivery->id,
            'last_lat' => (float) $this->delivery->last_lat,
            'last_lng' => (float) $this->delivery->last_lng,
            'last_location_at' => $this->delivery->last_location_at?->toIso8601String(),
            'status' => $this->delivery->status->value,
            'rider_name' => $this->delivery->rider?->name,
        ];
    }

    public function broadcastAs(): string
    {
        return 'delivery.location-updated';
    }
}
