<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GCashPaymentController extends Controller
{
    public function show(Order $order): View|RedirectResponse
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->payment_method !== 'gcash' || $order->payment_status === 'completed') {
            return redirect()->route('orders.show', $order);
        }

        $order->load('shop');

        return view('marketplace.orders.gcash-payment', compact('order'));
    }

    public function upload(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'image', 'max:5120'],
        ]);

        if ($order->payment_proof_path) {
            Storage::disk('public')->delete($order->payment_proof_path);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $order->update([
            'payment_proof_path' => $path,
            'payment_status' => 'pending_verification',
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'Payment proof uploaded! Waiting for seller confirmation.');
    }
}
