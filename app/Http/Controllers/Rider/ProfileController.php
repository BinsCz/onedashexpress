<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('rider.profile.edit', [
            'user' => $request->user()->load('riderProfile'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $request->user()->id],
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:male,female,other'],
            'date_of_birth' => ['required', 'date'],
            'civil_status' => ['required', 'in:single,married,widowed,separated'],
            'nationality' => ['required', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
            'mobile_number' => ['required', 'string', 'max:20'],
            'alternate_contact' => ['nullable', 'string', 'max:20'],
            'address_street' => ['required', 'string', 'max:255'],
            'address_city' => ['required', 'string', 'max:255'],
            'address_province' => ['required', 'string', 'max:255'],
            'address_zip' => ['required', 'string', 'max:10'],
            'id_type' => ['required', 'string'],
            'id_number' => ['required', 'string', 'max:255'],
            'id_front_image' => ['nullable', 'image', 'max:2048'],
            'id_back_image' => ['nullable', 'image', 'max:2048'],
            'selfie_with_id' => ['nullable', 'image', 'max:2048'],
            'vehicle_type' => ['required', 'in:motorcycle,bicycle,car'],
            'vehicle_brand' => ['required', 'string', 'max:255'],
            'vehicle_model' => ['required', 'string', 'max:255'],
            'vehicle_color' => ['required', 'string', 'max:255'],
            'plate_number' => ['nullable', 'string', 'max:255'],
            'or_cr_upload' => ['nullable', 'image', 'max:2048'],
            'license_number' => ['nullable', 'string', 'max:255'],
            'license_expiry' => ['nullable', 'date'],
            'emergency_name' => ['required', 'string', 'max:255'],
            'emergency_relationship' => ['required', 'string', 'max:255'],
            'emergency_contact' => ['required', 'string', 'max:20'],
            'emergency_address' => ['nullable', 'string', 'max:255'],
            'preferred_area' => ['required', 'string', 'max:255'],
            'employment_type' => ['required', 'in:full-time,part-time'],
            'has_experience' => ['required', 'boolean'],
            'years_experience' => ['nullable', 'integer', 'min:0'],
        ]);

        // Update email
        if ($request->user()->email !== $validated['email']) {
            $request->user()->update(['email' => $validated['email'], 'email_verified_at' => null]);
        }

        $profile = $request->user()->riderProfile;
        
        if (!$profile) {
            return Redirect::route('rider.profile.edit')->withErrors(['error' => 'Rider profile not found. Please contact support.']);
        }

        // Handle file uploads
        if ($request->hasFile('profile_photo')) {
            if ($profile->profile_photo) Storage::disk('public')->delete($profile->profile_photo);
            $validated['profile_photo'] = $request->file('profile_photo')->store('rider/photos', 'public');
        }

        if ($request->hasFile('id_front_image')) {
            if ($profile->id_front_image) Storage::disk('public')->delete($profile->id_front_image);
            $validated['id_front_image'] = $request->file('id_front_image')->store('rider/ids', 'public');
        }

        if ($request->hasFile('id_back_image')) {
            if ($profile->id_back_image) Storage::disk('public')->delete($profile->id_back_image);
            $validated['id_back_image'] = $request->file('id_back_image')->store('rider/ids', 'public');
        }

        if ($request->hasFile('selfie_with_id')) {
            if ($profile->selfie_with_id) Storage::disk('public')->delete($profile->selfie_with_id);
            $validated['selfie_with_id'] = $request->file('selfie_with_id')->store('rider/ids', 'public');
        }

        if ($request->hasFile('or_cr_upload')) {
            if ($profile->or_cr_upload) Storage::disk('public')->delete($profile->or_cr_upload);
            $validated['or_cr_upload'] = $request->file('or_cr_upload')->store('rider/documents', 'public');
        }

        // Update profile
        $profile->update([
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'],
            'last_name' => $validated['last_name'],
            'gender' => $validated['gender'],
            'date_of_birth' => $validated['date_of_birth'],
            'civil_status' => $validated['civil_status'],
            'nationality' => $validated['nationality'],
            'profile_photo' => $validated['profile_photo'] ?? $profile->profile_photo,
            'mobile_number' => $validated['mobile_number'],
            'alternate_contact' => $validated['alternate_contact'],
            'current_address' => [
                'street' => $validated['address_street'],
                'city' => $validated['address_city'],
                'province' => $validated['address_province'],
                'zip' => $validated['address_zip'],
            ],
            'id_type' => $validated['id_type'],
            'id_number' => $validated['id_number'],
            'id_front_image' => $validated['id_front_image'] ?? $profile->id_front_image,
            'id_back_image' => $validated['id_back_image'] ?? $profile->id_back_image,
            'selfie_with_id' => $validated['selfie_with_id'] ?? $profile->selfie_with_id,
            'vehicle_type' => $validated['vehicle_type'],
            'vehicle_brand' => $validated['vehicle_brand'],
            'vehicle_model' => $validated['vehicle_model'],
            'vehicle_color' => $validated['vehicle_color'],
            'plate_number' => $validated['plate_number'],
            'or_cr_upload' => $validated['or_cr_upload'] ?? $profile->or_cr_upload,
            'license_number' => $validated['license_number'],
            'license_expiry' => $validated['license_expiry'],
            'emergency_contact' => [
                'name' => $validated['emergency_name'],
                'relationship' => $validated['emergency_relationship'],
                'contact' => $validated['emergency_contact'],
                'address' => $validated['emergency_address'],
            ],
            'preferred_area' => $validated['preferred_area'],
            'employment_type' => $validated['employment_type'],
            'has_experience' => $validated['has_experience'],
            'years_experience' => $validated['years_experience'],
        ]);

        return Redirect::route('rider.profile.edit')->with('status', 'profile-updated');
    }
}
