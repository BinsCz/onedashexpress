<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RiderRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:male,female,other'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'civil_status' => ['required', 'in:single,married,widowed,separated'],
            'nationality' => ['required', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
            'mobile_number' => ['required', 'string', 'max:20'],
            'alternate_contact' => ['nullable', 'string', 'max:20'],
            'address_street' => ['required', 'string', 'max:255'],
            'address_city' => ['required', 'string', 'max:255'],
            'address_province' => ['required', 'string', 'max:255'],
            'address_zip' => ['required', 'string', 'max:10'],
            'id_type' => ['required', 'string', 'max:255'],
            'id_number' => ['required', 'string', 'max:255'],
            'id_front_image' => ['required', 'image', 'max:2048'],
            'id_back_image' => ['required', 'image', 'max:2048'],
            'selfie_with_id' => ['required', 'image', 'max:2048'],
            'vehicle_type' => ['required', 'in:motorcycle,bicycle,car'],
            'vehicle_brand' => ['required', 'string', 'max:255'],
            'vehicle_model' => ['required', 'string', 'max:255'],
            'plate_number' => ['nullable', 'string', 'max:20'],
            'vehicle_color' => ['required', 'string', 'max:50'],
            'or_cr_upload' => ['nullable', 'image', 'max:2048'],
            'license_number' => ['nullable', 'string', 'max:50'],
            'license_expiry' => ['nullable', 'date', 'after:today'],
            'emergency_name' => ['required', 'string', 'max:255'],
            'emergency_relationship' => ['required', 'string', 'max:255'],
            'emergency_contact' => ['required', 'string', 'max:20'],
            'emergency_address' => ['nullable', 'string', 'max:500'],
            'preferred_area' => ['required', 'string', 'max:255'],
            'employment_type' => ['required', 'in:full-time,part-time'],
            'has_experience' => ['required', 'boolean'],
            'years_experience' => ['nullable', 'integer', 'min:0'],
            'terms_accepted' => ['required', 'accepted'],
            'privacy_accepted' => ['required', 'accepted'],
        ];
    }
}
