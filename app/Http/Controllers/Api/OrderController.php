<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Delivery;
use App\Models\FlashSale;
use App\Models\Order;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $orders = $request->user()
            ->orders()
            ->with(['shop', 'items', 'delivery'])
            ->latest('id')
            ->paginate(20);

        return response()->json($orders);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load(['shop', 'items.product', 'delivery']);

        return response()->json($order);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'address' => ['required', 'array'],
            'address.name' => ['required', 'string', 'max:120'],
            'address.phone' => ['required', 'string', 'max:30'],
            'address.line1' => ['required', 'string', 'max:255'],
            'address.city' => ['required', 'string', 'max:120'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use ($user, $validated) {
            $items = $user->cartItems()
                ->with(['product.activeFlashSale'])
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                return null;
            }

            $shopId = $items->first()->product->shop_id;
            if ($items->contains(fn (CartItem $i) => $i->product->shop_id !== $shopId)) {
                throw new \RuntimeException('Mixed-shop checkout not supported.');
            }

            $subtotal = 0.0;
            $payload = [];

            foreach ($items as $item) {
                $product = $item->product;
                $qty = min($item->quantity, $product->stock);
                if ($qty < 1) {
                    throw new \RuntimeException('Out of stock.');
                }
                $unit = (float) ($product->activeFlashSale?->flash_price ?? $product->price);
                $line = $unit * $qty;
                $subtotal += $line;
                $payload[] = ['product' => $product, 'qty' => $qty, 'unit' => $unit, 'line' => $line];
            }

            $voucher = null;
            $discount = 0.0;
            $code = strtoupper(trim((string) ($validated['voucher_code'] ?? '')));
            if ($code !== '') {
                $voucher = Voucher::query()->where('code', $code)->where('is_active', true)->first();
                if ($voucher) {
                    $discount = $voucher->type === 'fixed'
                        ? min((float) $voucher->value, $subtotal)
                        : min($subtotal, $subtotal * ((float) $voucher->value / 100));
                    $voucher->increment('used_count');
                }
            }

            $order = Order::query()->create([
                'order_number' => 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                'user_id' => $user->id,
                'shop_id' => $shopId,
                'voucher_id' => $voucher?->id,
                'status' => OrderStatus::Pending,
                'subtotal' => $subtotal,
                'discount_total' => $discount,
                'shipping_fee' => 0,
                'total' => max(0, $subtotal - $discount),
                'shipping_address' => $validated['address'],
                'placed_at' => now(),
            ]);

            foreach ($payload as $row) {
                $order->items()->create([
                    'product_id' => $row['product']->id,
                    'product_name' => $row['product']->name,
                    'unit_price' => $row['unit'],
                    'quantity' => $row['qty'],
                    'line_total' => $row['line'],
                ]);

                $row['product']->decrement('stock', $row['qty']);

                $flashSale = FlashSale::query()
                    ->where('product_id', $row['product']->id)
                    ->where('is_active', true)
                    ->where('starts_at', '<=', now())
                    ->where('ends_at', '>=', now())
                    ->lockForUpdate()
                    ->first();

                if ($flashSale) {
                    $flashSale->increment('sold_count', $row['qty']);
                }
            }

            Delivery::query()->create([
                'order_id' => $order->id,
                'status' => 'preparing',
                'preparing_at' => now(),
                'tracking_number' => 'TRK-'.Str::upper(Str::random(10)),
            ]);

            CartItem::query()->where('user_id', $user->id)->delete();

            return $order;
        });

        if (! $order) {
            return response()->json(['message' => 'Cart is empty.'], 422);
        }

        $order->load(['items', 'delivery']);

        return response()->json($order, 201);
    }
}

