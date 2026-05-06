<?php

namespace App\Http\Controllers\Marketplace;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderCancellationController extends Controller
{
    public function store(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        abort_unless(in_array($order->status->value, ['pending', 'confirmed']), 403, 'Cannot cancel this order');

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            foreach ($order->items as $item) {
                $item->product?->increment('stock', $item->quantity);
            }

            $order->update([
                'status' => OrderStatus::Cancelled,
                'notes' => 'Cancelled by customer: ' . $validated['reason'],
            ]);
        });

        return redirect()->route('orders.show', $order)->with('success', 'Order cancelled successfully');
    }
}
