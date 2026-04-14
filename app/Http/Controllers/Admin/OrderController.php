<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $q = trim((string) $request->query('q', ''));

        $orders = Order::query()
            ->with(['customer', 'shop', 'delivery'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('order_number', 'like', '%'.$q.'%')
                        ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', '%'.$q.'%')->orWhere('email', 'like', '%'.$q.'%'))
                        ->orWhereHas('shop', fn ($shop) => $shop->where('name', 'like', '%'.$q.'%'));
                });
            })
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'q'));
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'shop', 'items.product', 'delivery']);

        $riders = User::query()
            ->where('role', 'rider')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.orders.show', compact('order', 'riders'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,out_for_delivery,delivered,cancelled'],
            'rider_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $order->status = OrderStatus::from($validated['status']);
        $order->save();

        $delivery = $order->delivery;
        if ($validated['rider_id'] ?? null) {
            if (! $delivery) {
                $delivery = Delivery::query()->create([
                    'order_id' => $order->id,
                    'status' => 'preparing',
                    'preparing_at' => now(),
                    'tracking_number' => 'TRK-'.strtoupper(str()->random(10)),
                ]);
            }

            $delivery->rider_id = (int) $validated['rider_id'];
            $delivery->save();
        }

        return back()->with('success', 'Order updated.');
    }
}
