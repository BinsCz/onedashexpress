<?php

namespace App\Http\Controllers\Seller;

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
        $shop = $request->user()->shop;
        abort_unless($shop && (int) $order->shop_id === (int) $shop->id, 403);

        abort_unless((int) $delivery->order_id === (int) $order->id, 404);

        DeliveryMessage::create([
            'delivery_id' => $delivery->id,
            'sender_id' => $request->user()->id,
            'body' => trim((string) $request->input('body')),
        ]);

        return back()->with('success', 'Message sent.');
    }
}

