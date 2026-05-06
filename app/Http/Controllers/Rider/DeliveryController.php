<?php

namespace App\Http\Controllers\Rider;

use App\Enums\DeliveryStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Rider\UpdateDeliveryStatusRequest;
use App\Models\Delivery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $q = trim((string) $request->query('q', ''));

        $deliveries = Delivery::query()
            ->where('rider_id', $request->user()->id)
            ->with(['order.shop', 'order.customer'])
            ->when($status !== '', fn (Builder $query) => $query->where('status', $status))
            ->when($q !== '', function (Builder $query) use ($q) {
                $query->where(function (Builder $inner) use ($q) {
                    $inner->where('tracking_number', 'like', "%{$q}%")
                        ->orWhereHas('order', fn (Builder $order) => $order->where('order_number', 'like', "%{$q}%"))
                        ->orWhereHas('order.shop', fn (Builder $shop) => $shop->where('name', 'like', "%{$q}%"));
                });
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $statusOptions = collect(DeliveryStatus::cases())->map(fn (DeliveryStatus $s) => $s->value)->all();

        return view('rider.deliveries.index', compact('deliveries', 'status', 'q', 'statusOptions'));
    }

    public function show(Request $request, Delivery $delivery): View
    {
        $this->authorize('view', $delivery);

        $delivery->load([
            'order.items.product',
            'order.customer',
            'order.shop.owner',
            'messages.sender',
            'issues.reporter',
            'proofs.uploader',
        ]);

        // Mark delivery messages as read for rider
        if ($request->user()->isRider()) {
            $delivery->messages()
                ->where('sender_id', '!=', $request->user()->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        $next = match ($delivery->status) {
            DeliveryStatus::Preparing => DeliveryStatus::PickedUp->value,
            DeliveryStatus::PickedUp => DeliveryStatus::OutForDelivery->value,
            DeliveryStatus::OutForDelivery => DeliveryStatus::Delivered->value,
            DeliveryStatus::Delivered => null,
        };

        $nextLabel = match ($delivery->status) {
            DeliveryStatus::Preparing => 'Mark as Picked Up',
            DeliveryStatus::PickedUp => 'Mark as Out for Delivery',
            DeliveryStatus::OutForDelivery => 'Mark as Delivered',
            DeliveryStatus::Delivered => null,
        };

        $nextBtnClass = match ($delivery->status) {
            DeliveryStatus::Preparing => 'bg-blue-600',
            DeliveryStatus::PickedUp => 'bg-amber-600',
            DeliveryStatus::OutForDelivery => 'bg-emerald-600',
            DeliveryStatus::Delivered => null,
        };

        return view('rider.deliveries.show', compact('delivery', 'next', 'nextLabel', 'nextBtnClass'));
    }

    public function update(UpdateDeliveryStatusRequest $request, Delivery $delivery): RedirectResponse
    {
        $this->authorize('update', $delivery);

        $validated = $request->validated();
        $nextStatus = DeliveryStatus::from($validated['status']);

        try {
            DB::transaction(function () use ($delivery, $nextStatus) {
                $delivery->refresh();
                $delivery->transitionTo($nextStatus);
                $delivery->save();

                if ($delivery->relationLoaded('order')) {
                    $delivery->unsetRelation('order');
                }

                $order = $delivery->order()->lockForUpdate()->first();
                if ($order && $order->status->value !== 'cancelled') {
                    if ($nextStatus === DeliveryStatus::OutForDelivery) {
                        $order->status = \App\Enums\OrderStatus::OutForDelivery;
                        $order->save();
                    }

                    if ($nextStatus === DeliveryStatus::Delivered) {
                        $order->status = \App\Enums\OrderStatus::Delivered;
                        $order->save();
                    }
                }
            });
        } catch (\DomainException $e) {
            return back()->with('error', 'That status change is no longer valid. Please refresh and try again.');
        }

        return back()->with('success', 'Delivery updated.');
    }
}
