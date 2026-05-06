<?php

namespace App\Models;

use App\Enums\UserRole;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar_path',
        'address',
        'provider',
        'provider_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'address' => 'array',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isSeller(): bool
    {
        return $this->role === UserRole::Seller;
    }

    public function isCustomer(): bool
    {
        return $this->role === UserRole::Customer;
    }

    public function isRider(): bool
    {
        return $this->role === UserRole::Rider;
    }

    public function shop(): HasOne
    {
        return $this->hasOne(Shop::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function deliveryMessages(): HasMany
    {
        return $this->hasMany(DeliveryMessage::class, 'sender_id');
    }

    public function deliveryIssues(): HasMany
    {
        return $this->hasMany(DeliveryIssue::class, 'reporter_id');
    }

    public function deliveryProofs(): HasMany
    {
        return $this->hasMany(DeliveryProof::class, 'uploaded_by');
    }

    public function sellerApplication(): HasOne
    {
        return $this->hasOne(SellerApplication::class);
    }

    public function riderProfile(): HasOne
    {
        return $this->hasOne(RiderProfile::class);
    }

    /**
     * Rider's assigned deliveries.
     */
    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class, 'rider_id');
    }

    /**
     * Get delivery stats for a rider.
     *
     * @return array{total: int, delivered: int, percentage: float}|null
     */
    public function deliveryStats(): ?array
    {
        if (! $this->isRider()) {
            return null;
        }

        $total = $this->deliveries()->count();
        $delivered = $this->deliveries()
            ->where('status', \App\Enums\DeliveryStatus::Delivered->value)
            ->count();

        $percentage = $total > 0 ? round(($delivered / $total) * 100, 1) : 0.0;

        return [
            'total' => $total,
            'delivered' => $delivered,
            'percentage' => $percentage,
        ];
    }
}
