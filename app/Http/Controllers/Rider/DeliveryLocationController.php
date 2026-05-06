<?php

namespace App\Http\Controllers\Rider;

use App\Enums\DeliveryStatus;
use App\Events\DeliveryLocationUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateDeliveryLocationRequest;
use App\Models\Delivery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DeliveryLocationController extends Controller
{
    public function update(UpdateDeliveryLocationRequest $request, Delivery $delivery): JsonResponse
    {
        try {
            return $this->storeLocation(
                $delivery,
                (float) $request->validated('lat'),
                (float) $request->validated('lng')
            );
        } catch (\Throwable $e) {
            Log::error('Delivery location update error: ' . $e->getMessage());

            return response()->json([
                'ok' => false,
                'message' => 'Server error',
            ], 500);
        }
    }

    public function signedUpdate(Request $request, Delivery $delivery): JsonResponse
    {
        try {
            $riderId = (int) $request->query('rider');

            if ($riderId < 1 || (int) $delivery->rider_id !== $riderId) {
                return response()->json([
                    'ok' => false,
                    'message' => 'This live sharing link is not valid for this delivery.',
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'lat' => ['required', 'numeric', 'between:-90,90'],
                'lng' => ['required', 'numeric', 'between:-180,180'],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Invalid location coordinates.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $validated = $validator->validated();

            return $this->storeLocation(
                $delivery,
                (float) $validated['lat'],
                (float) $validated['lng']
            );
        } catch (\Throwable $e) {
            Log::error('Signed delivery location update error: ' . $e->getMessage());

            return response()->json([
                'ok' => false,
                'message' => 'Server error',
            ], 500);
        }
    }

    public function signedCancel(Request $request, Delivery $delivery): JsonResponse
    {
        try {
            $riderId = (int) $request->query('rider');

            if ($riderId < 1 || (int) $delivery->rider_id !== $riderId) {
                return response()->json([
                    'ok' => false,
                    'message' => 'This live sharing link is not valid for this delivery.',
                ], 403);
            }

            $delivery->update([
                'live_location_sharing' => false,
                'live_location_cancelled_at' => now(),
            ]);

            return response()->json([
                'ok' => true,
                'live_location_sharing' => false,
            ]);
        } catch (\Throwable $e) {
            Log::error('Signed delivery location cancel error: ' . $e->getMessage());

            return response()->json([
                'ok' => false,
                'message' => 'Server error',
            ], 500);
        }
    }

    private function storeLocation(Delivery $delivery, float $lat, float $lng): JsonResponse
    {
        if (! in_array($delivery->status, [DeliveryStatus::PickedUp, DeliveryStatus::OutForDelivery], true)) {
            return response()->json([
                'ok' => false,
                'message' => 'Location updates are only allowed while the delivery is in progress.',
            ], 422);
        }

        $delivery->update([
            'last_lat' => $lat,
            'last_lng' => $lng,
            'last_location_at' => now(),
            'live_location_sharing' => true,
            'live_location_started_at' => $delivery->live_location_started_at ?? now(),
            'live_location_cancelled_at' => null,
        ]);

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
    }
}
