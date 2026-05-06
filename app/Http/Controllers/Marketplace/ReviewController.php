<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        abort_unless($order->status->value === 'delivered', 403, 'Can only review delivered orders');

        $existingReview = Review::where('user_id', auth()->id())
            ->where('shop_id', $order->shop_id)
            ->whereHas('product', fn($q) => $q->whereIn('id', $order->items->pluck('product_id')))
            ->exists();

        if ($existingReview) {
            return redirect()->route('orders.show', $order)->with('error', 'You already reviewed this order');
        }

        return view('marketplace.reviews.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        abort_unless($order->status->value === 'delivered', 403);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'product_id' => ['nullable', 'exists:products,id'],
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'shop_id' => $order->shop_id,
            'product_id' => $validated['product_id'] ?? null,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'Review submitted successfully!');
    }
}
