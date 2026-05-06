<?php

namespace App\Models;

use App\Enums\DeliveryStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'rider_id',
        'status',
        'tracking_number',
        'preparing_at',
        'picked_up_at',
        'out_for_delivery_at',
        'delivered_at',
        'estimated_delivery_at',
        'eta_note',
        'last_lat',
        'last_lng',
        'last_location_at',
        'live_location_sharing',
        'live_location_started_at',
        'live_location_cancelled_at',
    ];

    protected $casts = [
        'status' => DeliveryStatus::class,
        'preparing_at' => 'datetime',
        'picked_up_at' => 'datetime',
        'out_for_delivery_at' => 'datetime',
        'delivered_at' => 'datetime',
        'estimated_delivery_at' => 'datetime',
        'last_location_at' => 'datetime',
        'live_location_sharing' => 'boolean',
        'live_location_started_at' => 'datetime',
        'live_location_cancelled_at' => 'datetime',
    ];

    /* ========================
        RELATIONSHIPS
    ======================== */

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function rider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rider_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(DeliveryMessage::class);
    }

    public function issues(): HasMany
    {
        return $this->hasMany(DeliveryIssue::class);
    }

    public function proofs(): HasMany
    {
        return $this->hasMany(DeliveryProof::class);
    }

    public function declines(): HasMany
    {
        return $this->hasMany(DeliveryDecline::class);
    }

    /* ========================
        LOCATION HELPERS (NEW)
    ======================== */

    public function getHasLocationAttribute(): bool
    {
        return !is_null($this->last_lat) && !is_null($this->last_lng);
    }

    public function getLocationArrayAttribute(): ?array
    {
        if (!$this->has_location) {
            return null;
        }

        return [
            'lat' => (float) $this->last_lat,
            'lng' => (float) $this->last_lng,
            'at' => optional($this->last_location_at)?->toIso8601String(),
        ];
    }

    /* ========================
        STATUS LOGIC
    ======================== */

    public function canTransitionTo(DeliveryStatus $nextStatus): bool
    {
        $current = $this->status ?? DeliveryStatus::Preparing;

        if ($nextStatus === $current) {
            return true;
        }

        return match ($current) {
            DeliveryStatus::Preparing => $nextStatus === DeliveryStatus::PickedUp,
            DeliveryStatus::PickedUp => $nextStatus === DeliveryStatus::OutForDelivery,
            DeliveryStatus::OutForDelivery => $nextStatus === DeliveryStatus::Delivered,
            DeliveryStatus::Delivered => false,
        };
    }

    public function transitionTo(DeliveryStatus $nextStatus): void
    {
        if (! $this->canTransitionTo($nextStatus)) {
            $current = $this->status ?? DeliveryStatus::Preparing;
            throw new \DomainException(
                "Invalid delivery status transition: {$current->value} -> {$nextStatus->value}"
            );
        }

        $now = now();

        $this->status = $nextStatus;

        match ($nextStatus) {
            DeliveryStatus::Preparing => $this->preparing_at ??= $now,
            DeliveryStatus::PickedUp => $this->picked_up_at ??= $now,
            DeliveryStatus::OutForDelivery => $this->out_for_delivery_at ??= $now,
            DeliveryStatus::Delivered => $this->delivered_at ??= $now,
        };

        // 🔥 CRITICAL FIX: save changes
        $this->save();
    }
}
