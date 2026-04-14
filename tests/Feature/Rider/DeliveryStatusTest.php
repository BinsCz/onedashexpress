<?php

namespace Tests\Feature\Rider;

use App\Enums\DeliveryStatus;
use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DeliveryStatusTest extends TestCase
{
    use RefreshDatabase;

    private function createDeliveryForRider(User $rider, array $deliveryAttrs = []): Delivery
    {
        $seller = User::factory()->create(['role' => UserRole::Seller]);
        $shop = Shop::query()->create([
            'user_id' => $seller->id,
            'name' => 'Test Shop',
            'slug' => 'test-shop-'.Str::lower(Str::random(6)),
            'is_active' => true,
            'approved_at' => now(),
        ]);

        $customer = User::factory()->create(['role' => UserRole::Customer]);

        $order = Order::query()->create([
            'order_number' => 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
            'user_id' => $customer->id,
            'shop_id' => $shop->id,
            'status' => OrderStatus::Pending,
            'subtotal' => 100,
            'discount_total' => 0,
            'shipping_fee' => 0,
            'total' => 100,
            'payment_method' => null,
            'notes' => null,
            'shipping_address' => [
                'name' => 'Customer',
                'phone' => '09171234567',
                'line1' => '123 Main St',
                'city' => 'Local City',
            ],
            'placed_at' => now(),
        ]);

        $order->items()->create([
            'product_id' => null,
            'product_name' => 'Test Item',
            'unit_price' => 100,
            'quantity' => 1,
            'line_total' => 100,
        ]);

        return Delivery::query()->create(array_merge([
            'order_id' => $order->id,
            'rider_id' => $rider->id,
            'status' => DeliveryStatus::Preparing,
            'tracking_number' => 'TRK-'.Str::upper(Str::random(10)),
            'preparing_at' => now(),
        ], $deliveryAttrs));
    }

    public function test_rider_can_advance_delivery_status_in_order(): void
    {
        $rider = User::factory()->create(['role' => UserRole::Rider]);
        $delivery = $this->createDeliveryForRider($rider);

        $this->actingAs($rider)
            ->put(route('rider.deliveries.update', $delivery), ['status' => 'picked_up'])
            ->assertRedirect();

        $delivery->refresh();
        $this->assertSame('picked_up', $delivery->status->value);
        $this->assertNotNull($delivery->picked_up_at);
        $this->assertNull($delivery->out_for_delivery_at);
        $this->assertNull($delivery->delivered_at);

        $this->actingAs($rider)
            ->put(route('rider.deliveries.update', $delivery), ['status' => 'out_for_delivery'])
            ->assertRedirect();

        $delivery->refresh();
        $this->assertSame('out_for_delivery', $delivery->status->value);
        $this->assertNotNull($delivery->out_for_delivery_at);

        $delivery->order->refresh();
        $this->assertSame('out_for_delivery', $delivery->order->status->value);

        $this->actingAs($rider)
            ->put(route('rider.deliveries.update', $delivery), ['status' => 'delivered'])
            ->assertRedirect();

        $delivery->refresh();
        $this->assertSame('delivered', $delivery->status->value);
        $this->assertNotNull($delivery->delivered_at);

        $delivery->order->refresh();
        $this->assertSame('delivered', $delivery->order->status->value);
    }

    public function test_rider_cannot_skip_delivery_statuses(): void
    {
        $rider = User::factory()->create(['role' => UserRole::Rider]);
        $delivery = $this->createDeliveryForRider($rider);

        $this->actingAs($rider)
            ->put(route('rider.deliveries.update', $delivery), ['status' => 'delivered'])
            ->assertSessionHasErrors('status');
    }

    public function test_other_rider_cannot_view_or_update_delivery(): void
    {
        $rider = User::factory()->create(['role' => UserRole::Rider]);
        $other = User::factory()->create(['role' => UserRole::Rider]);
        $delivery = $this->createDeliveryForRider($rider);

        $this->actingAs($other)
            ->get(route('rider.deliveries.show', $delivery))
            ->assertForbidden();

        $this->actingAs($other)
            ->put(route('rider.deliveries.update', $delivery), ['status' => 'picked_up'])
            ->assertForbidden();
    }
}

