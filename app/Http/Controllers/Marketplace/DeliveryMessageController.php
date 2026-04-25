<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeliveryMessageRequest;
use App\Models\Delivery;
use App\Models\DeliveryMessage;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;

class DeliveryMessageController extends Controller
{
    public function store(StoreDeliveryMessageRequest $request, Order $order, Delivery $delivery): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        abort_unless((int) $delivery->order_id === (int) $order->id, 404);

        DeliveryMessage::create([
            'delivery_id' => $delivery->id,
            'sender_id' => $request->user()->id,
            'body' => trim((string) $request->input('body')),
        ]);

        return back()->with('success', 'Message sent.');
    }
}

