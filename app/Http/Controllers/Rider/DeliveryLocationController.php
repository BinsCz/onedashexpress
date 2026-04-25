<?php

namespace App\Http\Controllers\Rider;

use App\Enums\DeliveryStatus;
use App\Events\DeliveryLocationUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateDeliveryLocationRequest;
use App\Models\Delivery;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class DeliveryLocationController extends Controller
{
    public function update(UpdateDeliveryLocationRequest $request, Delivery $delivery): JsonResponse
    {
        try {
            // 🚦 Only allow live location updates during active delivery
            if (! in_array($delivery->status, [DeliveryStatus::PickedUp, DeliveryStatus::OutForDelivery], true)) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Location updates are only allowed while the delivery is in progress.',
                ], 422);
            }

            // ✅ Get validated data (from FormRequest)
            $lat = (float) $request->validated('lat');
            $lng = (float) $request->validated('lng');

            // 💾 Update safely
            $delivery->update([
                'last_lat' => $lat,
                'last_lng' => $lng,
                'last_location_at' => now(),
            ]);

            // 📡 Broadcast safely — never let a broadcasting failure break the API response
            try {
                broadcast(new DeliveryLocationUpdated($delivery))->toOthers();
            } catch (\Throwable $e) {
                Log::error('Broadcast failed (DeliveryLocationUpdated): ' . $e->getMessage());
            }

            return response()->json([
                'ok' => true,
                'lat' => $lat,
                'lng' => $lng,
                'last_location_at' => $delivery->fresh()->last_location_at?->toIso8601String(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Delivery location update error: ' . $e->getMessage());

            return response()->json([
                'ok' => false,
                'message' => 'Server error',
            ], 500);
        }
    }
}

