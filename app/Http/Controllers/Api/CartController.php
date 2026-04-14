<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $items = $request->user()
            ->cartItems()
            ->with(['product.shop', 'product.activeFlashSale'])
            ->latest('id')
            ->get();

        return response()->json($items);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $product = Product::query()->where('is_active', true)->findOrFail($validated['product_id']);
        $quantity = min((int) ($validated['quantity'] ?? 1), (int) $product->stock);

        if ($quantity < 1) {
            return response()->json(['message' => 'Out of stock.'], 422);
        }

        $item = CartItem::query()->updateOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $product->id],
            ['quantity' => $quantity],
        );

        return response()->json($item, 201);
    }

    public function update(Request $request, CartItem $cartItem): JsonResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $cartItem->load('product');
        $cartItem->quantity = min((int) $validated['quantity'], (int) $cartItem->product->stock);
        $cartItem->save();

        return response()->json($cartItem);
    }

    public function destroy(Request $request, CartItem $cartItem): JsonResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $cartItem->delete();

        return response()->json(['deleted' => true]);
    }
}

