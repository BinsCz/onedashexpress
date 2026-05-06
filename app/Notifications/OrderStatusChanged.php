<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusMessages = [
            'confirmed' => 'Your order has been confirmed!',
            'processing' => 'Your order is being prepared.',
            'out_for_delivery' => 'Your order is out for delivery!',
            'delivered' => 'Your order has been delivered!',
            'cancelled' => 'Your order has been cancelled.',
        ];

        $message = $statusMessages[$this->order->status->value] ?? 'Your order status has been updated.';

        return (new MailMessage)
            ->subject('Order ' . $this->order->order_number . ' - Status Update')
            ->line($message)
            ->line('Order Number: ' . $this->order->order_number)
            ->line('Status: ' . ucfirst(str_replace('_', ' ', $this->order->status->value)))
            ->action('View Order', route('orders.show', $this->order))
            ->line('Thank you for shopping with OneDash Express!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'status' => $this->order->status->value,
            'message' => 'Order status updated to ' . $this->order->status->value,
        ];
    }
}
