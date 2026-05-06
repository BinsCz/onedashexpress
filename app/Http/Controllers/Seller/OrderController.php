<?php

namespace App\Http\Controllers\Seller;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $shop = $request->user()->shop;

        $status = trim((string) $request->query('status', ''));
        $q = trim((string) $request->query('q', ''));

        $orders = Order::query()
            ->where('shop_id', $shop?->id ?? 0)
            ->with(['customer', 'items', 'delivery'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('order_number', 'like', '%'.$q.'%')
                        ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', '%'.$q.'%')->orWhere('email', 'like', '%'.$q.'%'));
                });
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('seller.orders.index', compact('shop', 'orders', 'status', 'q'));
    }

    public function show(Request $request, Order $order): View
    {
        $shop = $request->user()->shop;
        abort_unless($shop && $order->shop_id === $shop->id, 403);

        $order->load([
            'customer',
            'items.product',
            'delivery.rider',
            'delivery.messages.sender',
            'delivery.issues.reporter',
            'delivery.proofs.uploader',
        ]);

        return view('seller.orders.show', compact('shop', 'order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $shop = $request->user()->shop;
        abort_unless($shop && $order->shop_id === $shop->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'string'],
            'payment_status' => ['nullable', 'string', 'in:pending,pending_verification,completed'],
        ]);

        $order->status = OrderStatus::from($validated['status']);
        
        if (isset($validated['payment_status'])) {
            $order->payment_status = $validated['payment_status'];
            if ($validated['payment_status'] === 'completed') {
                $order->payment_confirmed_at = now();
            }
        }
        
        $order->save();

        return back()->with('success', 'Order updated.');
    }
}
