<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rider Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'profile-updated')
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    Profile updated successfully!
                </div>
            @endif

            <form method="POST" action="{{ route('rider.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PATCH')

                <!-- Personal Information -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Personal Information</h2>
                    <div class="space-y-4">
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="first_name" value="First Name" />
                                <x-text-input id="first_name" name="first_name" :value="old('first_name', $user->riderProfile?->first_name ?? '')" required />
                                <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="middle_name" value="Middle Name" />
                                <x-text-input id="middle_name" name="middle_name" :value="old('middle_name', $user->riderProfile?->middle_name ?? '')" />
                            </div>
                            <div>
                                <x-input-label for="last_name" value="Last Name" />
                                <x-text-input id="last_name" name="last_name" :value="old('last_name', $user->riderProfile?->last_name ?? '')" required />
                                <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="gender" value="Gender" />
                                <select id="gender" name="gender" class="border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                    <option value="male" {{ old('gender', $user->riderProfile?->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $user->riderProfile?->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $user->riderProfile?->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="date_of_birth" value="Date of Birth" />
                                <x-text-input id="date_of_birth" type="date" name="date_of_birth" :value="old('date_of_birth', optional($user->riderProfile)->date_of_birth?->format('Y-m-d') ?? '')" required />
                                <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="civil_status" value="Civil Status" />
                                <select id="civil_status" name="civil_status" class="border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                    <option value="single" {{ old('civil_status', $user->riderProfile?->civil_status ?? '') == 'single' ? 'selected' : '' }}>Single</option>
                                    <option value="married" {{ old('civil_status', $user->riderProfile?->civil_status ?? '') == 'married' ? 'selected' : '' }}>Married</option>
                                    <option value="widowed" {{ old('civil_status', $user->riderProfile?->civil_status ?? '') == 'widowed' ? 'selected' : '' }}>Widowed</option>
                                    <option value="separated" {{ old('civil_status', $user->riderProfile?->civil_status ?? '') == 'separated' ? 'selected' : '' }}>Separated</option>
                                </select>
                                <x-input-error :messages="$errors->get('civil_status')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="nationality" value="Nationality" />
                                <x-text-input id="nationality" name="nationality" :value="old('nationality', $user->riderProfile?->nationality ?? 'Filipino')" required />
                                <x-input-error :messages="$errors->get('nationality')" class="mt-2" />
                            </div>
                        </div>
                        <div>
                            <x-input-label for="profile_photo" value="Profile Photo" />
                            @if($user->riderProfile?->profile_photo)
                                <img src="{{ asset('storage/' . $user->riderProfile->profile_photo) }}" class="w-20 h-20 rounded-full mb-2">
                            @endif
                            <input id="profile_photo" type="file" name="profile_photo" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600" />
                            <x-input-error :messages="$errors->get('profile_photo')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Contact Information</h2>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="mobile_number" value="Mobile Number" />
                                <x-text-input id="mobile_number" name="mobile_number" :value="old('mobile_number', $user->riderProfile?->mobile_number ?? '')" required />
                                <x-input-error :messages="$errors->get('mobile_number')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="alternate_contact" value="Alternate Contact" />
                                <x-text-input id="alternate_contact" name="alternate_contact" :value="old('alternate_contact', $user->riderProfile?->alternate_contact ?? '')" />
                            </div>
                        </div>
                        <div>
                            <x-input-label for="address_street" value="Current Address" />
                            <x-text-input id="address_street" name="address_street" :value="old('address_street', optional($user->riderProfile)->current_address['street'] ?? '')" placeholder="Street, Barangay" required />
                            <x-input-error :messages="$errors->get('address_street')" class="mt-2" />
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="address_city" value="City/Municipality" />
                                <x-text-input id="address_city" name="address_city" :value="old('address_city', optional($user->riderProfile)->current_address['city'] ?? '')" required />
                                <x-input-error :messages="$errors->get('address_city')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="address_province" value="Province" />
                                <x-text-input id="address_province" name="address_province" :value="old('address_province', optional($user->riderProfile)->current_address['province'] ?? '')" required />
                                <x-input-error :messages="$errors->get('address_province')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="address_zip" value="ZIP Code" />
                                <x-text-input id="address_zip" name="address_zip" :value="old('address_zip', optional($user->riderProfile)->current_address['zip'] ?? '')" required />
                                <x-input-error :messages="$errors->get('address_zip')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Identification -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Identification</h2>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="id_type" value="Government Valid ID Type" />
                                <select id="id_type" name="id_type" class="border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                    <option value="passport" {{ old('id_type', $user->riderProfile?->id_type ?? '') == 'passport' ? 'selected' : '' }}>Passport</option>
                                    <option value="drivers_license" {{ old('id_type', $user->riderProfile?->id_type ?? '') == 'drivers_license' ? 'selected' : '' }}>Driver's License</option>
                                    <option value="national_id" {{ old('id_type', $user->riderProfile?->id_type ?? '') == 'national_id' ? 'selected' : '' }}>National ID</option>
                                    <option value="umid" {{ old('id_type', $user->riderProfile?->id_type ?? '') == 'umid' ? 'selected' : '' }}>UMID</option>
                                    <option value="postal_id" {{ old('id_type', $user->riderProfile?->id_type ?? '') == 'postal_id' ? 'selected' : '' }}>Postal ID</option>
                                </select>
                                <x-input-error :messages="$errors->get('id_type')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="id_number" value="ID Number" />
                                <x-text-input id="id_number" name="id_number" :value="old('id_number', $user->riderProfile?->id_number ?? '')" required />
                                <x-input-error :messages="$errors->get('id_number')" class="mt-2" />
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="id_front_image" value="Front ID Image" />
                                @if($user->riderProfile?->id_front_image)
                                    <img src="{{ asset('storage/' . $user->riderProfile->id_front_image) }}" class="w-full h-24 object-cover mb-2">
                                @endif
                                <input id="id_front_image" type="file" name="id_front_image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600" />
                                <x-input-error :messages="$errors->get('id_front_image')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="id_back_image" value="Back ID Image" />
                                @if($user->riderProfile?->id_back_image)
                                    <img src="{{ asset('storage/' . $user->riderProfile->id_back_image) }}" class="w-full h-24 object-cover mb-2">
                                @endif
                                <input id="id_back_image" type="file" name="id_back_image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600" />
                                <x-input-error :messages="$errors->get('id_back_image')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="selfie_with_id" value="Selfie with ID" />
                                @if($user->riderProfile?->selfie_with_id)
                                    <img src="{{ asset('storage/' . $user->riderProfile->selfie_with_id) }}" class="w-full h-24 object-cover mb-2">
                                @endif
                                <input id="selfie_with_id" type="file" name="selfie_with_id" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600" />
                                <x-input-error :messages="$errors->get('selfie_with_id')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vehicle Information -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Vehicle Information</h2>
                    <div class="space-y-4">
                        <div>
                            <x-input-label for="vehicle_type" value="Vehicle Type" />
                            <select id="vehicle_type" name="vehicle_type" class="border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                <option value="motorcycle" {{ old('vehicle_type', $user->riderProfile?->vehicle_type ?? '') == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                                <option value="bicycle" {{ old('vehicle_type', $user->riderProfile?->vehicle_type ?? '') == 'bicycle' ? 'selected' : '' }}>Bicycle</option>
                                <option value="car" {{ old('vehicle_type', $user->riderProfile?->vehicle_type ?? '') == 'car' ? 'selected' : '' }}>Car</option>
                            </select>
                            <x-input-error :messages="$errors->get('vehicle_type')" class="mt-2" />
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="vehicle_brand" value="Vehicle Brand" />
                                <x-text-input id="vehicle_brand" name="vehicle_brand" :value="old('vehicle_brand', $user->riderProfile?->vehicle_brand ?? '')" required />
                                <x-input-error :messages="$errors->get('vehicle_brand')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="vehicle_model" value="Vehicle Model" />
                                <x-text-input id="vehicle_model" name="vehicle_model" :value="old('vehicle_model', $user->riderProfile?->vehicle_model ?? '')" required />
                                <x-input-error :messages="$errors->get('vehicle_model')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="vehicle_color" value="Color" />
                                <x-text-input id="vehicle_color" name="vehicle_color" :value="old('vehicle_color', $user->riderProfile?->vehicle_color ?? '')" required />
                                <x-input-error :messages="$errors->get('vehicle_color')" class="mt-2" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="plate_number" value="Plate Number" />
                                <x-text-input id="plate_number" name="plate_number" :value="old('plate_number', $user->riderProfile?->plate_number ?? '')" />
                            </div>
                            <div>
                                <x-input-label for="or_cr_upload" value="OR/CR Upload" />
                                @if($user->riderProfile?->or_cr_upload)
                                    <a href="{{ asset('storage/' . $user->riderProfile->or_cr_upload) }}" target="_blank" class="text-sm text-market-orange">View Current</a>
                                @endif
                                <input id="or_cr_upload" type="file" name="or_cr_upload" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600" />
                                <x-input-error :messages="$errors->get('or_cr_upload')" class="mt-2" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="license_number" value="Driver's License Number" />
                                <x-text-input id="license_number" name="license_number" :value="old('license_number', $user->riderProfile?->license_number ?? '')" />
                                <x-input-error :messages="$errors->get('license_number')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="license_expiry" value="License Expiry Date" />
                                <x-text-input id="license_expiry" type="date" name="license_expiry" :value="old('license_expiry', optional($user->riderProfile)->license_expiry?->format('Y-m-d') ?? '')" />
                                <x-input-error :messages="$errors->get('license_expiry')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Emergency Contact</h2>
                    <div class="space-y-4">
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="emergency_name" value="Full Name" />
                                <x-text-input id="emergency_name" name="emergency_name" :value="old('emergency_name', optional($user->riderProfile)->emergency_contact['name'] ?? '')" required />
                                <x-input-error :messages="$errors->get('emergency_name')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="emergency_relationship" value="Relationship" />
                                <x-text-input id="emergency_relationship" name="emergency_relationship" :value="old('emergency_relationship', optional($user->riderProfile)->emergency_contact['relationship'] ?? '')" required />
                                <x-input-error :messages="$errors->get('emergency_relationship')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="emergency_contact" value="Contact Number" />
                                <x-text-input id="emergency_contact" name="emergency_contact" :value="old('emergency_contact', optional($user->riderProfile)->emergency_contact['contact'] ?? '')" required />
                                <x-input-error :messages="$errors->get('emergency_contact')" class="mt-2" />
                            </div>
                        </div>
                        <div>
                            <x-input-label for="emergency_address" value="Address" />
                            <x-text-input id="emergency_address" name="emergency_address" :value="old('emergency_address', optional($user->riderProfile)->emergency_contact['address'] ?? '')" />
                        </div>
                    </div>
                </div>

                <!-- Work Information -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Work Information</h2>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="preferred_area" value="Preferred Delivery Area" />
                                <x-text-input id="preferred_area" name="preferred_area" :value="old('preferred_area', $user->riderProfile?->preferred_area ?? '')" required />
                                <x-input-error :messages="$errors->get('preferred_area')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="employment_type" value="Employment Type" />
                                <select id="employment_type" name="employment_type" class="border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                    <option value="full-time" {{ old('employment_type', $user->riderProfile?->employment_type ?? '') == 'full-time' ? 'selected' : '' }}>Full-time</option>
                                    <option value="part-time" {{ old('employment_type', $user->riderProfile?->employment_type ?? '') == 'part-time' ? 'selected' : '' }}>Part-time</option>
                                </select>
                                <x-input-error :messages="$errors->get('employment_type')" class="mt-2" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="has_experience" value="Previous Delivery Experience" />
                                <select id="has_experience" name="has_experience" class="border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                    <option value="0" {{ old('has_experience', $user->riderProfile?->has_experience ?? 0) == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ old('has_experience', $user->riderProfile?->has_experience ?? 0) == '1' ? 'selected' : '' }}>Yes</option>
                                </select>
                                <x-input-error :messages="$errors->get('has_experience')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="years_experience" value="Years of Experience" />
                                <x-text-input id="years_experience" type="number" name="years_experience" :value="old('years_experience', $user->riderProfile?->years_experience ?? '')" min="0" />
                                <x-input-error :messages="$errors->get('years_experience')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Account Settings -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Account Settings</h2>
                    <div class="space-y-4">
                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <x-primary-button class="rounded-2xl py-3 px-6 text-sm font-black">
                        Update Profile
                    </x-primary-button>
                </div>
            </form>

            <!-- Change Password -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
