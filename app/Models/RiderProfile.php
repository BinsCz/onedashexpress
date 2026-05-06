<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiderProfile extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'civil_status',
        'nationality',
        'profile_photo',
        'mobile_number',
        'alternate_contact',
        'current_address',
        'id_type',
        'id_number',
        'id_front_image',
        'id_back_image',
        'selfie_with_id',
        'vehicle_type',
        'vehicle_brand',
        'vehicle_model',
        'plate_number',
        'vehicle_color',
        'or_cr_upload',
        'license_number',
        'license_expiry',
        'emergency_contact',
        'preferred_area',
        'availability_schedule',
        'employment_type',
        'has_experience',
        'years_experience',
        'status',
        'rejection_reason',
        'approved_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'license_expiry' => 'date',
        'current_address' => 'array',
        'emergency_contact' => 'array',
        'availability_schedule' => 'array',
        'has_experience' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }
}
