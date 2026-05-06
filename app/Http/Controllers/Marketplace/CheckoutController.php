<?php

namespace App\Http\Controllers\Marketplace;

use App\Enums\OrderStatus;
use App\Events\OrderPlaced;
use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Delivery;
use App\Models\FlashSale;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $items = $request->user()
            ->cartItems()
            ->with(['product.shop', 'product.activeFlashSale'])
            ->orderByDesc('updated_at')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $riders = \App\Models\User::query()
            ->where('role', \App\Enums\UserRole::Rider->value)
            ->orderBy('name')
            ->get()
            ->map(fn ($rider) => [
                'id' => $rider->id,
                'name' => $rider->name,
                'phone' => $rider->phone,
                'stats' => $rider->deliveryStats(),
            ]);

        return view('marketplace.checkout.create', compact('items', 'riders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'address.name' => ['required', 'string', 'max:120'],
            'address.phone' => ['required', 'string', 'max:30'],
            'address.line1' => ['nullable', 'string', 'max:255'],
            'address.city' => ['nullable', 'string', 'max:120'],
            'address.notes' => ['nullable', 'string', 'max:255'],
            'address.lat' => ['required', 'numeric', 'between:-90,90'],
            'address.lng' => ['required', 'numeric', 'between:-180,180'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'rider_id' => ['required', 'integer', 'exists:users,id'],
        ], [
            'address.lat.required' => 'Please click “Use my location” and allow location access.',
            'address.lng.required' => 'Please click “Use my location” and allow location access.',
            'rider_id.required' => 'Please choose a rider for delivery.',
        ]);

        $rider = \App\Models\User::query()
            ->where('id', $validated['rider_id'])
            ->where('role', \App\Enums\UserRole::Rider->value)
            ->first();

        if (! $rider) {
            return redirect()->route('checkout.create')->with('error', 'The selected rider is not available.');
        }

        $user = $request->user();

        return DB::transaction(function () use ($user, $validated, $rider) {
            $items = $user->cartItems()
                ->with(['product.shop', 'product.activeFlashSale'])
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
            }

            $shopId = $items->first()->product->shop_id;
            $mixedShop = $items->contains(fn (CartItem $item) => $item->product->shop_id !== $shopId);

            if ($mixedShop) {
                return redirect()->route('cart.index')->with('error', 'Please checkout products from one shop at a time.');
            }

            $subtotal = 0.0;
            $orderItemsPayload = [];

            foreach ($items as $item) {
                $product = $item->product;

                if (! $product->is_active || $product->stock < 1) {
                    return redirect()->route('cart.index')->with('error', "Some items are unavailable: {$product->name}.");
                }

                $qty = min($item->quantity, $product->stock);
                if ($qty < 1) {
                    return redirect()->route('cart.index')->with('error', "Some items are out of stock: {$product->name}.");
                }

                $unitPrice = (float) $product->price;

                $flashSale = $product->activeFlashSale;
                if ($flashSale && $flashSale->remaining_stock > 0) {
                    $unitPrice = (float) $flashSale->flash_price;
                }

                $lineTotal = $unitPrice * $qty;
                $subtotal += $lineTotal;

                $orderItemsPayload[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $voucher = null;
            $discountTotal = 0.0;
            $code = trim((string) ($validated['voucher_code'] ?? ''));

            if ($code !== '') {
                $voucher = Voucher::query()
                    ->where('code', strtoupper($code))
                    ->where('is_active', true)
                    ->first();

                if (! $voucher) {
                    return redirect()->route('checkout.create')->with('error', 'Invalid voucher code.');
                }

                if ($voucher->starts_at && now()->lt($voucher->starts_at)) {
                    return redirect()->route('checkout.create')->with('error', 'This voucher is not active yet.');
                }

                if ($voucher->ends_at && now()->gt($voucher->ends_at)) {
                    return redirect()->route('checkout.create')->with('error', 'This voucher has expired.');
                }

                if ($voucher->min_order_total && $subtotal < (float) $voucher->min_order_total) {
                    return redirect()->route('checkout.create')->with('error', 'Order total does not meet voucher requirements.');
                }

                if ($voucher->usage_limit !== null && $voucher->used_count >= $voucher->usage_limit) {
                    return redirect()->route('checkout.create')->with('error', 'This voucher has reached its usage limit.');
                }

                $discountTotal = match ($voucher->type) {
                    'fixed' => min((float) $voucher->value, $subtotal),
                    default => min($subtotal, $subtotal * ((float) $voucher->value / 100)),
                };
            }

            $shippingFee = 0.0;
            $total = max(0, $subtotal - $discountTotal + $shippingFee);

            $order = Order::query()->create([
                'order_number' => 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                'user_id' => $user->id,
                'shop_id' => $shopId,
                'voucher_id' => $voucher?->id,
                'status' => OrderStatus::Pending,
                'subtotal' => $subtotal,
                'discount_total' => $discountTotal,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'payment_method' => $validated['payment_method'] ?? 'cash',
                'payment_status' => ($validated['payment_method'] ?? 'cash') === 'gcash' ? 'pending' : 'completed',
                'notes' => $validated['address']['notes'] ?? null,
                'shipping_address' => [
                    'name' => $validated['address']['name'],
                    'phone' => $validated['address']['phone'],
                    'line1' => $validated['address']['line1'] ?? null,
                    'city' => $validated['address']['city'] ?? null,
                    'lat' => $validated['address']['lat'],
                    'lng' => $validated['address']['lng'],
                ],
                'placed_at' => now(),
            ]);

            foreach ($orderItemsPayload as $payload) {
                $order->items()->create($payload);

                $product = $items->firstWhere('product_id', $payload['product_id'])->product;
                $product->decrement('stock', (int) $payload['quantity']);

                $flashSale = FlashSale::query()
                    ->where('product_id', $product->id)
                    ->where('is_active', true)
                    ->where('starts_at', '<=', now())
                    ->where('ends_at', '>=', now())
                    ->lockForUpdate()
                    ->first();

                if ($flashSale) {
                    $flashSale->increment('sold_count', (int) $payload['quantity']);
                }
            }

            if ($voucher) {
                $voucher->increment('used_count');
            }

            Delivery::query()->create([
                'order_id' => $order->id,
                'rider_id' => $rider->id,
                'status' => 'preparing',
                'preparing_at' => now(),
                'tracking_number' => 'TRK-'.Str::upper(Str::random(10)),
            ]);

            CartItem::query()->where('user_id', $user->id)->delete();

            OrderPlaced::dispatch($order);

            if (($validated['payment_method'] ?? 'cash') === 'gcash') {
                return redirect()->route('orders.gcash-payment', $order)->with('success', 'Order placed! Please complete GCash payment.');
            }

            return redirect()->route('orders.index')->with('success', 'Order #' . $order->order_number . ' placed successfully!');
        });
    }
}
