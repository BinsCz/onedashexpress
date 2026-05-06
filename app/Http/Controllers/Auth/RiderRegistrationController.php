<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\RiderRegistrationRequest;
use App\Models\RiderProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class RiderRegistrationController extends Controller
{
    public function create()
    {
        return view('auth.rider-register');
    }

    public function store(RiderRegistrationRequest $request)
    {
        DB::beginTransaction();
        
        try {
            $user = User::create([
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => UserRole::Rider,
                'phone' => $request->mobile_number,
            ]);

            $profileData = [
                'user_id' => $user->id,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'gender' => $request->gender,
                'date_of_birth' => $request->date_of_birth,
                'civil_status' => $request->civil_status,
                'nationality' => $request->nationality,
                'mobile_number' => $request->mobile_number,
                'alternate_contact' => $request->alternate_contact,
                'current_address' => [
                    'street' => $request->address_street,
                    'city' => $request->address_city,
                    'province' => $request->address_province,
                    'zip' => $request->address_zip,
                ],
                'id_type' => $request->id_type,
                'id_number' => $request->id_number,
                'vehicle_type' => $request->vehicle_type,
                'vehicle_brand' => $request->vehicle_brand,
                'vehicle_model' => $request->vehicle_model,
                'plate_number' => $request->plate_number,
                'vehicle_color' => $request->vehicle_color,
                'license_number' => $request->license_number,
                'license_expiry' => $request->license_expiry,
                'emergency_contact' => [
                    'name' => $request->emergency_name,
                    'relationship' => $request->emergency_relationship,
                    'contact' => $request->emergency_contact,
                    'address' => $request->emergency_address,
                ],
                'preferred_area' => $request->preferred_area,
                'employment_type' => $request->employment_type,
                'has_experience' => $request->has_experience,
                'years_experience' => $request->years_experience,
            ];

            if ($request->hasFile('profile_photo')) {
                $profileData['profile_photo'] = $request->file('profile_photo')->store('riders/photos', 'public');
            }

            if ($request->hasFile('id_front_image')) {
                $profileData['id_front_image'] = $request->file('id_front_image')->store('riders/ids', 'public');
            }

            if ($request->hasFile('id_back_image')) {
                $profileData['id_back_image'] = $request->file('id_back_image')->store('riders/ids', 'public');
            }

            if ($request->hasFile('selfie_with_id')) {
                $profileData['selfie_with_id'] = $request->file('selfie_with_id')->store('riders/selfies', 'public');
            }

            if ($request->hasFile('or_cr_upload')) {
                $profileData['or_cr_upload'] = $request->file('or_cr_upload')->store('riders/documents', 'public');
            }

            RiderProfile::create($profileData);

            event(new Registered($user));

            DB::commit();

            Auth::login($user);

            return redirect()->route('rider.dashboard')->with('success', 'Registration submitted! Your application is pending approval.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Registration failed. Please try again.']);
        }
    }
}
