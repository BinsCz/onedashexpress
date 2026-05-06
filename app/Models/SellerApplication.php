<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'gender',
        'date_of_birth',
        'mobile_number',
        'email',
        'home_address',
        'profile_photo',
        'shop_name',
        'business_type',
        'category',
        'description',
        'store_logo',
        'store_banner',
        'address',
        'city',
        'province',
        'operating_hours',
        'pickup_address',
        'government_id',
        'business_permit',
        'tax_id',
        'dti_sec_registration',
        'proof_of_address',
        'bank_statement',
        'bank_name',
        'account_name',
        'account_number',
        'ewallet_type',
        'ewallet_number',
        'shipping_method',
        'delivery_radius',
        'return_policy',
        'cod_available',
        'terms_accepted',
        'privacy_accepted',
        'phone',
        'status',
        'admin_note',
        'reviewed_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'delivery_radius' => 'decimal:2',
        'cod_available' => 'boolean',
        'terms_accepted' => 'boolean',
        'privacy_accepted' => 'boolean',
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

