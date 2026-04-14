<?php

namespace App\Http\Controllers\Rider;

use App\Enums\DeliveryStatus;
use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $base = Delivery::query()->where('rider_id', $userId);

        $offersBase = Delivery::query()
            ->whereNull('rider_id')
            ->where('status', DeliveryStatus::Preparing->value)
            ->whereDoesntHave('declines', fn (Builder $q) => $q->where('rider_id', $userId));

        $stats = [
            'active' => (clone $base)->where('status', '!=', DeliveryStatus::Delivered->value)->count(),
            'preparing' => (clone $base)->where('status', DeliveryStatus::Preparing->value)->count(),
            'out_for_delivery' => (clone $base)->where('status', DeliveryStatus::OutForDelivery->value)->count(),
            'delivered_today' => (clone $base)
                ->whereNotNull('delivered_at')
                ->whereDate('delivered_at', now()->toDateString())
                ->count(),
            'offers' => (clone $offersBase)->count(),
        ];

        $activeDeliveries = (clone $base)
            ->where('status', '!=', DeliveryStatus::Delivered->value)
            ->with(['order.shop', 'order.customer'])
            ->latest('id')
            ->limit(10)
            ->get();

        $recentDeliveries = (clone $base)
            ->with(['order.shop', 'order.customer'])
            ->latest('id')
            ->limit(20)
            ->get();

        return view('rider.dashboard', compact('stats', 'activeDeliveries', 'recentDeliveries'));
    }
}
