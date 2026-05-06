<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;

// Test route for debugging tracking
Route::get('/test/tracking/{order}', function (Order $order) {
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
})->name('test.tracking');