<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPlaced implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order->load(['customer', 'shop', 'delivery']);
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('order.' . $this->order->id),
            new PrivateChannel('user.' . $this->order->user_id),
            new PrivateChannel('shop.' . $this->order->shop_id),
            new Channel('rider.offers'), // Public for all riders
        ];
    }

    public function broadcastWith(): array
    {
        $address = $this->order->shipping_address ?? [];
        return [
            'order' => [
                'id' => $this->order->id,
                'order_number' => $this->order->order_number,
                'total' => $this->order->total,
                'status' => $this->order->status->value,
                'shop' => $this->order->shop?->only(['id', 'name']),
                'customer' => $this->order->customer?->only(['id', 'name']),
                'dropoff' => [
                    'lat' => $address['lat'] ?? null,
                    'lng' => $address['lng'] ?? null,
                    'name' => $address['name'] ?? null,
                    'phone' => $address['phone'] ?? null,
                ],
            ],
            'delivery' => $this->order->delivery?->only(['id', 'tracking_number']),
        ];
    }

    public function broadcastAs(): string
    {
        return 'order.placed';
    }
}

