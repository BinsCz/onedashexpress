<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateDeliveryLocationRequest;
use App\Models\Delivery;
use App\Events\DeliveryLocationUpdated;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class DeliveryLocationController extends Controller
{
    public function update(UpdateDeliveryLocationRequest $request, Delivery $delivery): JsonResponse
    {
        $delivery->last_lat = (float) $request->input('lat');
        $delivery->last_lng = (float) $request->input('lng');
        $delivery->last_location_at = Carbon::now();
        $delivery->save();

        broadcast(new DeliveryLocationUpdated($delivery));

        return response()->json([
            'ok' => true,
            'last_location_at' => $delivery->last_location_at?->toIso8601String(),
        ]);
    }
}

