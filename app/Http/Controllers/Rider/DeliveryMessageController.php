<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeliveryMessageRequest;
use App\Models\Delivery;
use App\Models\DeliveryMessage;
use Illuminate\Http\RedirectResponse;

class DeliveryMessageController extends Controller
{
    public function store(StoreDeliveryMessageRequest $request, Delivery $delivery): RedirectResponse
    {
        DeliveryMessage::create([
            'delivery_id' => $delivery->id,
            'sender_id' => $request->user()->id,
            'body' => trim((string) $request->input('body')),
        ]);

        return back()->with('success', 'Message sent.');
    }
}

