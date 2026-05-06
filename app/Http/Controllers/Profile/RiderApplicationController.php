<?php

namespace App\Http\Controllers\Profile;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\RiderRegistrationRequest;
use App\Models\RiderProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiderApplicationController extends Controller
{
    public function create()
    {
        $user = auth()->user();
        
        if ($user->isRider()) {
            return redirect()->route('rider.dashboard');
        }
        
        if ($user->riderProfile) {
            return redirect()->route('profile.rider-application.status');
        }
        
        return view('profile.rider-application');
    }

    public function store(RiderRegistrationRequest $request)
    {
        $user = auth()->user();
        
        if ($user->riderProfile) {
            return back()->withErrors(['error' => 'You have already submitted a rider application.']);
        }

        DB::beginTransaction();
        
        try {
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

            DB::commit();

            return redirect()->route('profile.rider-application.status')
                ->with('success', 'Rider application submitted successfully! Waiting for admin approval.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Application submission failed. Please try again.']);
        }
    }

    public function status()
    {
        $user = auth()->user();
        $application = $user->riderProfile;
        
        if (!$application) {
            return redirect()->route('profile.rider-application.create');
        }
        
        return view('profile.rider-application-status', compact('application'));
    }
}
