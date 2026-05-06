<?php

namespace App\Providers;

use App\Models\Delivery;
use App\Models\Order;
use App\Observers\OrderObserver;
use App\Policies\DeliveryPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Order::observe(OrderObserver::class);
        
        Gate::policy(Delivery::class, DeliveryPolicy::class);

        View::composer([
            'layouts.market',
            'layouts.navigation',
            'layouts.rider.topbar',
            'components.profile-layout',
        ], function ($view) {
            $user = auth()->user();
            $deliveryChats = collect();

            if ($user && $user->isCustomer()) {
                $orderIds = $user->orders()->pluck('id');

                $deliveryChats = \App\Models\DeliveryMessage::query()
                    ->whereIn('delivery_id', function ($query) use ($orderIds) {
                        $query->select('id')
                            ->from('deliveries')
                            ->whereIn('order_id', $orderIds);
                    })
                    ->where('sender_id', '!=', $user->id)
                    ->whereNull('read_at')
                    ->with(['sender', 'delivery.order'])
                    ->latest()
                    ->get()
                    ->unique('delivery_id')
                    ->take(10)
                    ->values();
            }

            if ($user && $user->isRider()) {
                $deliveryIds = \App\Models\Delivery::where('rider_id', $user->id)->pluck('id');

                $deliveryChats = \App\Models\DeliveryMessage::query()
                    ->whereIn('delivery_id', $deliveryIds)
                    ->where('sender_id', '!=', $user->id)
                    ->whereNull('read_at')
                    ->with(['sender', 'delivery.order'])
                    ->latest()
                    ->get()
                    ->unique('delivery_id')
                    ->take(10)
                    ->values();
            }

            $view->with('deliveryChats', $deliveryChats);
        });
    }
}
