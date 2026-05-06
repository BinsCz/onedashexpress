<x-profile-layout>
    <div class="flex items-center justify-between gap-3 mb-8">
        <div>
            <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">My Account</div>
            <h1 class="text-xl font-extrabold tracking-tight">Apply as Delivery Rider</h1>
        </div>
        <a href="{{ route('market.profile.edit') }}" class="text-sm font-semibold text-market-orange hover:underline">
            Back to profile
        </a>
    </div>
    <div class="group relative rounded-3xl border border-gray-200 bg-white p-8 shadow-md transition hover:shadow-xl dark:border-gray-800 dark:bg-gray-900">
        <div class="pointer-events-none absolute inset-0 rounded-3xl ring-1 ring-inset ring-white/40 dark:ring-gray-800/40"></div>
        
        <div class="mb-6">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Complete this application to become a delivery rider for OneDash Express. Your application will be reviewed by our admin team.
            </p>
        </div>

                    <form method="POST" action="{{ route('profile.rider-application.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Personal Information -->
                        <div class="border-b pb-6 dark:border-gray-700">
                            <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Personal Information</h2>
                            <div class="space-y-4">
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <x-input-label for="first_name" value="First Name" />
                                        <x-text-input id="first_name" name="first_name" :value="old('first_name')" required />
                                        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="middle_name" value="Middle Name (Optional)" />
                                        <x-text-input id="middle_name" name="middle_name" :value="old('middle_name')" />
                                    </div>
                                    <div>
                                        <x-input-label for="last_name" value="Last Name" />
                                        <x-text-input id="last_name" name="last_name" :value="old('last_name')" required />
                                        <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="gender" value="Gender" />
                                        <select id="gender" name="gender" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                            <option value="">Select Gender</option>
                                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="date_of_birth" value="Date of Birth" />
                                        <x-text-input id="date_of_birth" type="date" name="date_of_birth" :value="old('date_of_birth')" required />
                                        <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="civil_status" value="Civil Status" />
                                        <select id="civil_status" name="civil_status" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                            <option value="">Select Status</option>
                                            <option value="single" {{ old('civil_status') == 'single' ? 'selected' : '' }}>Single</option>
                                            <option value="married" {{ old('civil_status') == 'married' ? 'selected' : '' }}>Married</option>
                                            <option value="widowed" {{ old('civil_status') == 'widowed' ? 'selected' : '' }}>Widowed</option>
                                            <option value="separated" {{ old('civil_status') == 'separated' ? 'selected' : '' }}>Separated</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('civil_status')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="nationality" value="Nationality" />
                                        <x-text-input id="nationality" name="nationality" value="Filipino" required />
                                        <x-input-error :messages="$errors->get('nationality')" class="mt-2" />
                                    </div>
                                </div>
                                <div>
                                    <x-input-label for="profile_photo" value="Profile Photo (Optional)" />
                                    <input id="profile_photo" type="file" name="profile_photo" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600" />
                                    <x-input-error :messages="$errors->get('profile_photo')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="border-b pb-6 dark:border-gray-700">
                            <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Contact Information</h2>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="mobile_number" value="Mobile Number" />
                                        <x-text-input id="mobile_number" name="mobile_number" :value="old('mobile_number')" required />
                                        <x-input-error :messages="$errors->get('mobile_number')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="alternate_contact" value="Alternate Contact (Optional)" />
                                        <x-text-input id="alternate_contact" name="alternate_contact" :value="old('alternate_contact')" />
                                    </div>
                                </div>
                                <div>
                                    <x-input-label for="address_street" value="Current Address" />
                                    <x-text-input id="address_street" name="address_street" :value="old('address_street')" placeholder="Street, Barangay" required />
                                    <x-input-error :messages="$errors->get('address_street')" class="mt-2" />
                                </div>
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <x-input-label for="address_city" value="City/Municipality" />
                                        <x-text-input id="address_city" name="address_city" :value="old('address_city')" required />
                                        <x-input-error :messages="$errors->get('address_city')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="address_province" value="Province" />
                                        <x-text-input id="address_province" name="address_province" :value="old('address_province')" required />
                                        <x-input-error :messages="$errors->get('address_province')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="address_zip" value="ZIP Code" />
                                        <x-text-input id="address_zip" name="address_zip" :value="old('address_zip')" required />
                                        <x-input-error :messages="$errors->get('address_zip')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Identification -->
                        <div class="border-b pb-6 dark:border-gray-700">
                            <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Identification / Verification</h2>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="id_type" value="Government Valid ID Type" />
                                        <select id="id_type" name="id_type" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                            <option value="">Select ID Type</option>
                                            <option value="passport" {{ old('id_type') == 'passport' ? 'selected' : '' }}>Passport</option>
                                            <option value="drivers_license" {{ old('id_type') == 'drivers_license' ? 'selected' : '' }}>Driver's License</option>
                                            <option value="national_id" {{ old('id_type') == 'national_id' ? 'selected' : '' }}>National ID</option>
                                            <option value="umid" {{ old('id_type') == 'umid' ? 'selected' : '' }}>UMID</option>
                                            <option value="postal_id" {{ old('id_type') == 'postal_id' ? 'selected' : '' }}>Postal ID</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('id_type')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="id_number" value="ID Number" />
                                        <x-text-input id="id_number" name="id_number" :value="old('id_number')" required />
                                        <x-input-error :messages="$errors->get('id_number')" class="mt-2" />
                                    </div>
                                </div>
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <x-input-label for="id_front_image" value="Upload Front ID Image" />
                                        <input id="id_front_image" type="file" name="id_front_image" accept="image/*" required class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600" />
                                        <x-input-error :messages="$errors->get('id_front_image')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="id_back_image" value="Upload Back ID Image" />
                                        <input id="id_back_image" type="file" name="id_back_image" accept="image/*" required class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600" />
                                        <x-input-error :messages="$errors->get('id_back_image')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="selfie_with_id" value="Selfie with ID" />
                                        <input id="selfie_with_id" type="file" name="selfie_with_id" accept="image/*" required class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600" />
                                        <x-input-error :messages="$errors->get('selfie_with_id')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vehicle Information -->
                        <div class="border-b pb-6 dark:border-gray-700">
                            <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Vehicle Information</h2>
                            <div class="space-y-4">
                                <div>
                                    <x-input-label for="vehicle_type" value="Vehicle Type" />
                                    <select id="vehicle_type" name="vehicle_type" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                        <option value="">Select Vehicle Type</option>
                                        <option value="motorcycle" {{ old('vehicle_type') == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                                        <option value="bicycle" {{ old('vehicle_type') == 'bicycle' ? 'selected' : '' }}>Bicycle</option>
                                        <option value="car" {{ old('vehicle_type') == 'car' ? 'selected' : '' }}>Car</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('vehicle_type')" class="mt-2" />
                                </div>
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <x-input-label for="vehicle_brand" value="Vehicle Brand" />
                                        <x-text-input id="vehicle_brand" name="vehicle_brand" :value="old('vehicle_brand')" required />
                                        <x-input-error :messages="$errors->get('vehicle_brand')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="vehicle_model" value="Vehicle Model" />
                                        <x-text-input id="vehicle_model" name="vehicle_model" :value="old('vehicle_model')" required />
                                        <x-input-error :messages="$errors->get('vehicle_model')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="vehicle_color" value="Color" />
                                        <x-text-input id="vehicle_color" name="vehicle_color" :value="old('vehicle_color')" required />
                                        <x-input-error :messages="$errors->get('vehicle_color')" class="mt-2" />
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="plate_number" value="Plate Number (if applicable)" />
                                        <x-text-input id="plate_number" name="plate_number" :value="old('plate_number')" />
                                        <x-input-error :messages="$errors->get('plate_number')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="or_cr_upload" value="OR/CR Upload (for motorcycle/car)" />
                                        <input id="or_cr_upload" type="file" name="or_cr_upload" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600" />
                                        <x-input-error :messages="$errors->get('or_cr_upload')" class="mt-2" />
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="license_number" value="Driver's License Number (if motorized)" />
                                        <x-text-input id="license_number" name="license_number" :value="old('license_number')" />
                                        <x-input-error :messages="$errors->get('license_number')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="license_expiry" value="License Expiry Date" />
                                        <x-text-input id="license_expiry" type="date" name="license_expiry" :value="old('license_expiry')" />
                                        <x-input-error :messages="$errors->get('license_expiry')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <div class="border-b pb-6 dark:border-gray-700">
                            <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Emergency Contact</h2>
                            <div class="space-y-4">
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <x-input-label for="emergency_name" value="Full Name" />
                                        <x-text-input id="emergency_name" name="emergency_name" :value="old('emergency_name')" required />
                                        <x-input-error :messages="$errors->get('emergency_name')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="emergency_relationship" value="Relationship" />
                                        <x-text-input id="emergency_relationship" name="emergency_relationship" :value="old('emergency_relationship')" required />
                                        <x-input-error :messages="$errors->get('emergency_relationship')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="emergency_contact" value="Contact Number" />
                                        <x-text-input id="emergency_contact" name="emergency_contact" :value="old('emergency_contact')" required />
                                        <x-input-error :messages="$errors->get('emergency_contact')" class="mt-2" />
                                    </div>
                                </div>
                                <div>
                                    <x-input-label for="emergency_address" value="Address (Optional)" />
                                    <x-text-input id="emergency_address" name="emergency_address" :value="old('emergency_address')" />
                                </div>
                            </div>
                        </div>

                        <!-- Work Information -->
                        <div class="border-b pb-6 dark:border-gray-700">
                            <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Work Information</h2>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="preferred_area" value="Preferred Delivery Area" />
                                        <x-text-input id="preferred_area" name="preferred_area" :value="old('preferred_area')" required />
                                        <x-input-error :messages="$errors->get('preferred_area')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="employment_type" value="Full-time / Part-time" />
                                        <select id="employment_type" name="employment_type" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                            <option value="">Select Type</option>
                                            <option value="full-time" {{ old('employment_type') == 'full-time' ? 'selected' : '' }}>Full-time</option>
                                            <option value="part-time" {{ old('employment_type') == 'part-time' ? 'selected' : '' }}>Part-time</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('employment_type')" class="mt-2" />
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="has_experience" value="Previous Delivery Experience" />
                                        <select id="has_experience" name="has_experience" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                            <option value="0" {{ old('has_experience') == '0' ? 'selected' : '' }}>No</option>
                                            <option value="1" {{ old('has_experience') == '1' ? 'selected' : '' }}>Yes</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('has_experience')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="years_experience" value="Years of Experience (if yes)" />
                                        <x-text-input id="years_experience" type="number" name="years_experience" :value="old('years_experience')" min="0" />
                                        <x-input-error :messages="$errors->get('years_experience')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Legal Agreements -->
                        <div class="space-y-3">
                            <div class="flex items-start">
                                <input id="terms_accepted" name="terms_accepted" type="checkbox" class="rounded border-gray-300 text-market-orange shadow-sm focus:ring-market-orange mt-1" required>
                                <label for="terms_accepted" class="ml-2 text-sm text-gray-600 dark:text-gray-400">
                                    I agree to the <a href="#" class="text-market-orange hover:underline">Terms & Conditions</a>
                                </label>
                            </div>
                            <x-input-error :messages="$errors->get('terms_accepted')" class="mt-2" />
                            
                            <div class="flex items-start">
                                <input id="privacy_accepted" name="privacy_accepted" type="checkbox" class="rounded border-gray-300 text-market-orange shadow-sm focus:ring-market-orange mt-1" required>
                                <label for="privacy_accepted" class="ml-2 text-sm text-gray-600 dark:text-gray-400">
                                    I agree to the <a href="#" class="text-market-orange hover:underline">Privacy Policy</a>
                                </label>
                            </div>
                            <x-input-error :messages="$errors->get('privacy_accepted')" class="mt-2" />
                        </div>

                        <div class="flex gap-4 pt-4">
                            <button type="submit" class="rounded-2xl bg-market-orange px-6 py-3 text-sm font-black text-white shadow-md transition hover:shadow-lg hover:bg-orange-600">
                                Submit Application
                            </button>
                            <a href="{{ route('market.profile.edit') }}" class="inline-flex items-center rounded-2xl bg-gray-300 px-6 py-3 text-sm font-black text-gray-700 transition hover:bg-gray-400">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
</x-profile-layout>
