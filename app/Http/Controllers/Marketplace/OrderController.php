<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['shop', 'items', 'delivery'])
            ->latest('id')
            ->paginate(20);

        return view('marketplace.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $order->load([
            'shop',
            'items.product',
            'delivery.rider',
            'delivery.issues.reporter',
            'delivery.proofs.uploader',
        ]);

        // Mark delivery messages as read for customer
        if ($order->delivery && $request->user()->isCustomer()) {
            $order->delivery->messages()
                ->where('sender_id', '!=', $request->user()->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        return view('marketplace.orders.show', compact('order'));
    }

    public function tracking(Request $request, Order $order): JsonResponse
    {
        abort_unless($order->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $order->load([
            'delivery.rider',
            'delivery.issues',
            'delivery.proofs',
        ]);

        $delivery = $order->delivery;

        if (! $delivery) {
            return response()->json([
                'ok' => true,
                'order_status' => (string) $order->status->value,
                'delivery' => null,
            ]);
        }

        $status = (string) $delivery->status->value;
        $rider = $delivery->rider;
        $riderStats = $rider?->deliveryStats();

        $location = null;
        if (
            in_array($status, ['picked_up', 'out_for_delivery'])
            && $delivery->live_location_sharing
            && $delivery->last_lat !== null
            && $delivery->last_lng !== null
            && $delivery->last_location_at !== null
        ) {
            $location = [
                'lat' => (float) $delivery->last_lat,
                'lng' => (float) $delivery->last_lng,
                'at' => $delivery->last_location_at->toIso8601String(),
                'map_url' => 'https://www.google.com/maps/search/?api=1&query='.urlencode($delivery->last_lat.','.$delivery->last_lng),
            ];
        }

        $issues = ($delivery->issues ?? collect())
            ->sortByDesc('id')
            ->take(2)
            ->map(fn ($issue) => [
                'type' => (string) $issue->type,
                'description' => (string) $issue->description,
                'created_at' => $issue->created_at?->toIso8601String(),
            ])
            ->values()
            ->all();

        $proofs = ($delivery->proofs ?? collect())
            ->sortByDesc('id')
            ->take(4)
            ->map(fn ($proof) => [
                'url' => asset('storage/'.$proof->file_path),
                'created_at' => $proof->created_at?->toIso8601String(),
            ])
            ->values()
            ->all();

        return response()->json([
            'ok' => true,
            'order_id' => $order->id,
            'delivery_id' => $delivery->id,
            'order_status' => (string) $order->status->value,
            'delivery' => [
                'status' => $status,
                'tracking_number' => $delivery->tracking_number,
                'estimated_delivery_at' => $delivery->estimated_delivery_at?->toIso8601String(),
                'eta_note' => $delivery->eta_note,
                'live_location_sharing' => (bool) $delivery->live_location_sharing,
                'rider' => $rider ? [
                    'name' => $rider->name,
                    'phone' => $rider->phone,
                    'stats' => $riderStats,
                ] : null,
                'timeline' => [
                    'preparing_at' => $delivery->preparing_at?->toIso8601String(),
                    'picked_up_at' => $delivery->picked_up_at?->toIso8601String(),
                    'out_for_delivery_at' => $delivery->out_for_delivery_at?->toIso8601String(),
                    'delivered_at' => $delivery->delivered_at?->toIso8601String(),
                ],
                'location' => $location,
                'issues' => $issues,
                'proofs' => $proofs,
            ],
        ]);
    }
}
