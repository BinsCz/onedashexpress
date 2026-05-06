<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Seller Information</h2>
        <p class="mt-1 text-sm text-gray-600">Update your seller profile and business information.</p>
    </header>

    <form method="post" action="{{ route('seller.profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Owner Information -->
        <div class="border-b pb-6">
            <h3 class="text-md font-semibold text-gray-800 mb-4">👤 Owner Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <x-input-label for="full_name" value="Full Name" />
                    <x-text-input id="full_name" name="full_name" type="text" class="mt-1 block w-full" :value="old('full_name', $sellerApplication->full_name ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('full_name')" />
                </div>

                <div>
                    <x-input-label for="gender" value="Gender" />
                    <select id="gender" name="gender" class="mt-1 block w-full border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm">
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender', $sellerApplication->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $sellerApplication->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $sellerApplication->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('gender')" />
                </div>

                <div>
                    <x-input-label for="date_of_birth" value="Date of Birth" />
                    <x-text-input id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full" :value="old('date_of_birth', $sellerApplication->date_of_birth?->format('Y-m-d') ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('date_of_birth')" />
                </div>

                <div>
                    <x-input-label for="mobile_number" value="Mobile Number" />
                    <x-text-input id="mobile_number" name="mobile_number" type="text" class="mt-1 block w-full" :value="old('mobile_number', $sellerApplication->mobile_number ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('mobile_number')" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $sellerApplication->email ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="home_address" value="Home Address" />
                    <textarea id="home_address" name="home_address" rows="2" class="mt-1 block w-full border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm">{{ old('home_address', $sellerApplication->home_address ?? '') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('home_address')" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="profile_photo" value="Profile Photo" />
                    @if($sellerApplication?->profile_photo)
                        <div class="mt-2 mb-2">
                            <img src="{{ Storage::url($sellerApplication->profile_photo) }}" alt="Profile" class="h-20 w-20 rounded-full object-cover">
                        </div>
                    @endif
                    <input id="profile_photo" name="profile_photo" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                    <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
                </div>
            </div>
        </div>

        <!-- Store Information -->
        <div class="border-b pb-6">
            <h3 class="text-md font-semibold text-gray-800 mb-4">🏪 Store Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <x-input-label for="shop_name" value="Store Name" />
                    <x-text-input id="shop_name" name="shop_name" type="text" class="mt-1 block w-full" :value="old('shop_name', $sellerApplication->shop_name ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('shop_name')" />
                </div>

                <div>
                    <x-input-label for="business_type" value="Business Type" />
                    <select id="business_type" name="business_type" class="mt-1 block w-full border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm">
                        <option value="">Select Type</option>
                        <option value="individual" {{ old('business_type', $sellerApplication->business_type ?? '') == 'individual' ? 'selected' : '' }}>Individual</option>
                        <option value="sole_proprietor" {{ old('business_type', $sellerApplication->business_type ?? '') == 'sole_proprietor' ? 'selected' : '' }}>Sole Proprietor</option>
                        <option value="partnership" {{ old('business_type', $sellerApplication->business_type ?? '') == 'partnership' ? 'selected' : '' }}>Partnership</option>
                        <option value="corporation" {{ old('business_type', $sellerApplication->business_type ?? '') == 'corporation' ? 'selected' : '' }}>Corporation</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('business_type')" />
                </div>

                <div>
                    <x-input-label for="category" value="Category" />
                    <select id="category" name="category" class="mt-1 block w-full border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm">
                        <option value="">Select Category</option>
                        <option value="Food" {{ old('category', $sellerApplication->category ?? '') == 'Food' ? 'selected' : '' }}>Food</option>
                        <option value="Grocery" {{ old('category', $sellerApplication->category ?? '') == 'Grocery' ? 'selected' : '' }}>Grocery</option>
                        <option value="Fashion" {{ old('category', $sellerApplication->category ?? '') == 'Fashion' ? 'selected' : '' }}>Fashion</option>
                        <option value="Electronics" {{ old('category', $sellerApplication->category ?? '') == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                        <option value="Health & Beauty" {{ old('category', $sellerApplication->category ?? '') == 'Health & Beauty' ? 'selected' : '' }}>Health & Beauty</option>
                        <option value="Home & Living" {{ old('category', $sellerApplication->category ?? '') == 'Home & Living' ? 'selected' : '' }}>Home & Living</option>
                        <option value="Others" {{ old('category', $sellerApplication->category ?? '') == 'Others' ? 'selected' : '' }}>Others</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('category')" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="description" value="Store Description" />
                    <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm">{{ old('description', $sellerApplication->description ?? '') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div>
                    <x-input-label for="store_logo" value="Store Logo" />
                    @if($sellerApplication?->store_logo)
                        <div class="mt-2 mb-2">
                            <img src="{{ Storage::url($sellerApplication->store_logo) }}" alt="Logo" class="h-20 w-20 rounded object-cover">
                        </div>
                    @endif
                    <input id="store_logo" name="store_logo" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                    <x-input-error class="mt-2" :messages="$errors->get('store_logo')" />
                </div>

                <div>
                    <x-input-label for="store_banner" value="Store Banner" />
                    @if($sellerApplication?->store_banner)
                        <div class="mt-2 mb-2">
                            <img src="{{ Storage::url($sellerApplication->store_banner) }}" alt="Banner" class="h-20 w-auto rounded object-cover">
                        </div>
                    @endif
                    <input id="store_banner" name="store_banner" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                    <x-input-error class="mt-2" :messages="$errors->get('store_banner')" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="address" value="Business Address" />
                    <textarea id="address" name="address" rows="2" class="mt-1 block w-full border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm">{{ old('address', $sellerApplication->address ?? '') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                </div>

                <div>
                    <x-input-label for="city" value="City" />
                    <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" :value="old('city', $sellerApplication->city ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('city')" />
                </div>

                <div>
                    <x-input-label for="province" value="Province" />
                    <x-text-input id="province" name="province" type="text" class="mt-1 block w-full" :value="old('province', $sellerApplication->province ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('province')" />
                </div>

                <div>
                    <x-input-label for="operating_hours" value="Operating Hours" />
                    <x-text-input id="operating_hours" name="operating_hours" type="text" class="mt-1 block w-full" :value="old('operating_hours', $sellerApplication->operating_hours ?? '')" placeholder="e.g., Mon-Fri 9AM-6PM" />
                    <x-input-error class="mt-2" :messages="$errors->get('operating_hours')" />
                </div>

                <div>
                    <x-input-label for="pickup_address" value="Pickup Address" />
                    <x-text-input id="pickup_address" name="pickup_address" type="text" class="mt-1 block w-full" :value="old('pickup_address', $sellerApplication->pickup_address ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('pickup_address')" />
                </div>
            </div>
        </div>

        <!-- Payout Information -->
        <div class="border-b pb-6">
            <h3 class="text-md font-semibold text-gray-800 mb-4">💳 Payout Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="bank_name" value="Bank Name" />
                    <x-text-input id="bank_name" name="bank_name" type="text" class="mt-1 block w-full" :value="old('bank_name', $sellerApplication->bank_name ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('bank_name')" />
                </div>

                <div>
                    <x-input-label for="account_name" value="Account Name" />
                    <x-text-input id="account_name" name="account_name" type="text" class="mt-1 block w-full" :value="old('account_name', $sellerApplication->account_name ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('account_name')" />
                </div>

                <div>
                    <x-input-label for="account_number" value="Account Number" />
                    <x-text-input id="account_number" name="account_number" type="text" class="mt-1 block w-full" :value="old('account_number', $sellerApplication->account_number ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('account_number')" />
                </div>

                <div>
                    <x-input-label for="ewallet_type" value="eWallet Type" />
                    <select id="ewallet_type" name="ewallet_type" class="mt-1 block w-full border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm">
                        <option value="">Select eWallet</option>
                        <option value="GCash" {{ old('ewallet_type', $sellerApplication->ewallet_type ?? '') == 'GCash' ? 'selected' : '' }}>GCash</option>
                        <option value="Maya" {{ old('ewallet_type', $sellerApplication->ewallet_type ?? '') == 'Maya' ? 'selected' : '' }}>Maya</option>
                        <option value="PayMaya" {{ old('ewallet_type', $sellerApplication->ewallet_type ?? '') == 'PayMaya' ? 'selected' : '' }}>PayMaya</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('ewallet_type')" />
                </div>

                <div>
                    <x-input-label for="ewallet_number" value="eWallet Number" />
                    <x-text-input id="ewallet_number" name="ewallet_number" type="text" class="mt-1 block w-full" :value="old('ewallet_number', $sellerApplication->ewallet_number ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('ewallet_number')" />
                </div>
            </div>
        </div>

        <!-- Delivery Settings -->
        <div class="pb-6">
            <h3 class="text-md font-semibold text-gray-800 mb-4">🚚 Delivery Settings</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="shipping_method" value="Shipping Method" />
                    <select id="shipping_method" name="shipping_method" class="mt-1 block w-full border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm">
                        <option value="platform_rider" {{ old('shipping_method', $sellerApplication->shipping_method ?? '') == 'platform_rider' ? 'selected' : '' }}>Platform Rider</option>
                        <option value="own_rider" {{ old('shipping_method', $sellerApplication->shipping_method ?? '') == 'own_rider' ? 'selected' : '' }}>Own Rider</option>
                        <option value="both" {{ old('shipping_method', $sellerApplication->shipping_method ?? '') == 'both' ? 'selected' : '' }}>Both</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('shipping_method')" />
                </div>

                <div>
                    <x-input-label for="delivery_radius" value="Delivery Radius (km)" />
                    <x-text-input id="delivery_radius" name="delivery_radius" type="number" step="0.01" class="mt-1 block w-full" :value="old('delivery_radius', $sellerApplication->delivery_radius ?? '')" />
                    <x-input-error class="mt-2" :messages="$errors->get('delivery_radius')" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="return_policy" value="Return Policy" />
                    <textarea id="return_policy" name="return_policy" rows="2" class="mt-1 block w-full border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm">{{ old('return_policy', $sellerApplication->return_policy ?? '') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('return_policy')" />
                </div>

                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="cod_available" value="1" {{ old('cod_available', $sellerApplication->cod_available ?? false) ? 'checked' : '' }} class="rounded border-gray-300 text-market-orange shadow-sm focus:border-market-orange focus:ring-market-orange">
                        <span class="ml-2 text-sm text-gray-700">COD (Cash on Delivery) Available</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
