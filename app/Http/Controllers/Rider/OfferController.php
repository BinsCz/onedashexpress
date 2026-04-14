<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\DeliveryDecline;
use App\Models\DeliveryMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function map(): View
    {
        return view('rider.offers.map');
    }

    public function offers(Request $request): JsonResponse
    {
        $riderId = (int) $request->user()->id;

        $deliveries = Delivery::query()
            ->whereNull('rider_id')
            ->where('status', 'preparing')
            ->whereDoesntHave('declines', fn (Builder $q) => $q->where('rider_id', $riderId))
            ->with(['order.shop'])
            ->latest('id')
            ->take(100)
            ->get();

        $payload = $deliveries->map(function (Delivery $delivery) {
            $address = (array) ($delivery->order?->shipping_address ?? []);

            $lat = $address['lat'] ?? null;
            $lng = $address['lng'] ?? null;

            $lat = is_numeric($lat) ? (float) $lat : null;
            $lng = is_numeric($lng) ? (float) $lng : null;

            return [
                'id' => $delivery->id,
                'tracking_number' => $delivery->tracking_number,
                'order_number' => $delivery->order?->order_number,
                'shop' => [
                    'name' => $delivery->order?->shop?->name,
                ],
                'dropoff' => [
                    'name' => $address['name'] ?? null,
                    'phone' => $address['phone'] ?? null,
                    'line1' => $address['line1'] ?? null,
                    'city' => $address['city'] ?? null,
                    'lat' => $lat,
                    'lng' => $lng,
                ],
                'has_coords' => $lat !== null && $lng !== null,
                'created_at' => $delivery->created_at?->toIso8601String(),
            ];
        })->values();

        return response()->json([
            'ok' => true,
            'offers' => $payload,
        ]);
    }

    public function accept(Request $request, Delivery $delivery): JsonResponse|RedirectResponse
    {
        $riderId = (int) $request->user()->id;

        try {
            $accepted = DB::transaction(function () use ($delivery, $riderId) {
                $locked = Delivery::query()
                    ->whereKey($delivery->id)
                    ->lockForUpdate()
                    ->first();

                if (! $locked) {
                    return null;
                }

                if ($locked->rider_id !== null || (string) $locked->status->value !== 'preparing') {
                    return false;
                }

                $locked->rider_id = $riderId;
                $locked->save();

                DeliveryMessage::create([
                    'delivery_id' => $locked->id,
                    'sender_id' => $riderId,
                    'body' => 'Accepted this delivery.',
                ]);

                return $locked;
            });
        } catch (\Throwable $e) {
            return response()->json(['ok' => false], 500);
        }

        if ($accepted === null) {
            return response()->json(['ok' => false], 404);
        }

        if ($accepted === false) {
            return response()->json(['ok' => false, 'message' => 'This offer is no longer available.'], 409);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'redirect' => route('rider.deliveries.show', $accepted),
            ]);
        }

        return redirect()->route('rider.deliveries.show', $accepted)->with('success', 'Delivery accepted.');
    }

    public function decline(Request $request, Delivery $delivery): JsonResponse
    {
        $riderId = (int) $request->user()->id;

        if ($delivery->rider_id !== null || (string) $delivery->status->value !== 'preparing') {
            return response()->json(['ok' => false, 'message' => 'This offer is no longer available.'], 409);
        }

        DeliveryDecline::query()->firstOrCreate([
            'delivery_id' => $delivery->id,
            'rider_id' => $riderId,
        ]);

        return response()->json(['ok' => true]);
    }
}

