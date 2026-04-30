<?php

namespace App\Providers;

use App\Models\Delivery;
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
        Gate::policy(Delivery::class, DeliveryPolicy::class);

        View::composer([
            'layouts.market',
            'layouts.navigation',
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
