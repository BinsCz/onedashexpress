<x-app-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Become a Seller</h2>
                
                <form method="POST" action="{{ route('seller.apply.store') }}" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <!-- Owner Information -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">👤 Owner / Representative Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Full Name *</label>
                                <input type="text" name="full_name" value="{{ old('full_name', auth()->user()->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('full_name')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Gender *</label>
                                <select name="gender" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date of Birth *</label>
                                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('date_of_birth')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Mobile Number *</label>
                                <input type="text" name="mobile_number" value="{{ old('mobile_number', auth()->user()->phone) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('mobile_number')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('email')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Home Address *</label>
                                <textarea name="home_address" rows="2" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">{{ old('home_address') }}</textarea>
                                @error('home_address')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Profile Photo</label>
                                <input type="file" name="profile_photo" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                                @error('profile_photo')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Store Information -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">🏪 Store / Business Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Store Name *</label>
                                <input type="text" name="shop_name" value="{{ old('shop_name') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('shop_name')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Business Type *</label>
                                <select name="business_type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                    <option value="">Select Type</option>
                                    <option value="individual">Individual</option>
                                    <option value="sole_proprietor">Sole Proprietor</option>
                                    <option value="partnership">Partnership</option>
                                    <option value="corporation">Corporation</option>
                                </select>
                                @error('business_type')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Category *</label>
                                <select name="category" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                    <option value="">Select Category</option>
                                    <option value="Food">Food</option>
                                    <option value="Grocery">Grocery</option>
                                    <option value="Fashion">Fashion</option>
                                    <option value="Electronics">Electronics</option>
                                    <option value="Health & Beauty">Health & Beauty</option>
                                    <option value="Home & Living">Home & Living</option>
                                    <option value="Others">Others</option>
                                </select>
                                @error('category')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Store Description *</label>
                                <textarea name="description" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">{{ old('description') }}</textarea>
                                @error('description')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Store Logo</label>
                                <input type="file" name="store_logo" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                                @error('store_logo')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Store Banner</label>
                                <input type="file" name="store_banner" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                                @error('store_banner')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Business Address *</label>
                                <textarea name="address" rows="2" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">{{ old('address') }}</textarea>
                                @error('address')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">City *</label>
                                <input type="text" name="city" value="{{ old('city') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('city')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Province</label>
                                <input type="text" name="province" value="{{ old('province') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('province')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Operating Hours</label>
                                <input type="text" name="operating_hours" value="{{ old('operating_hours') }}" placeholder="e.g., Mon-Fri 9AM-6PM" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('operating_hours')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pickup Address (if different)</label>
                                <input type="text" name="pickup_address" value="{{ old('pickup_address') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('pickup_address')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Verification Documents -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">📄 Verification / Legal Documents</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Valid Government ID *</label>
                                <input type="file" name="government_id" accept="image/*,application/pdf" required class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                                @error('government_id')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Business Permit</label>
                                <input type="file" name="business_permit" accept="image/*,application/pdf" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                                @error('business_permit')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">BIR / Tax ID</label>
                                <input type="file" name="tax_id" accept="image/*,application/pdf" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                                @error('tax_id')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">DTI / SEC Registration</label>
                                <input type="file" name="dti_sec_registration" accept="image/*,application/pdf" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                                @error('dti_sec_registration')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Proof of Address</label>
                                <input type="file" name="proof_of_address" accept="image/*,application/pdf" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                                @error('proof_of_address')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Bank Statement</label>
                                <input type="file" name="bank_statement" accept="image/*,application/pdf" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-market-orange file:text-white hover:file:bg-orange-600">
                                @error('bank_statement')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payout Information -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">💳 Payout / Payment Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Bank Name</label>
                                <input type="text" name="bank_name" value="{{ old('bank_name') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('bank_name')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Account Name</label>
                                <input type="text" name="account_name" value="{{ old('account_name') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('account_name')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Account Number</label>
                                <input type="text" name="account_number" value="{{ old('account_number') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('account_number')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">eWallet Type</label>
                                <select name="ewallet_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                    <option value="">Select eWallet</option>
                                    <option value="GCash">GCash</option>
                                    <option value="Maya">Maya</option>
                                    <option value="PayMaya">PayMaya</option>
                                </select>
                                @error('ewallet_type')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">eWallet Number</label>
                                <input type="text" name="ewallet_number" value="{{ old('ewallet_number') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('ewallet_number')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Delivery Settings -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">🚚 Selling / Delivery Settings</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Shipping Method *</label>
                                <select name="shipping_method" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                    <option value="platform_rider">Platform Rider</option>
                                    <option value="own_rider">Own Rider</option>
                                    <option value="both">Both</option>
                                </select>
                                @error('shipping_method')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Delivery Radius (km)</label>
                                <input type="number" step="0.01" name="delivery_radius" value="{{ old('delivery_radius') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">
                                @error('delivery_radius')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Return Policy</label>
                                <textarea name="return_policy" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-market-orange focus:ring-market-orange">{{ old('return_policy') }}</textarea>
                                @error('return_policy')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="cod_available" value="1" {{ old('cod_available', true) ? 'checked' : '' }} class="rounded border-gray-300 text-market-orange shadow-sm focus:border-market-orange focus:ring-market-orange">
                                    <span class="ml-2 text-sm text-gray-700">COD (Cash on Delivery) Available</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Agreements -->
                    <div class="pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">✅ Agreements</h3>
                        <div class="space-y-3">
                            <label class="flex items-start">
                                <input type="checkbox" name="terms_accepted" value="1" required class="mt-1 rounded border-gray-300 text-market-orange shadow-sm focus:border-market-orange focus:ring-market-orange">
                                <span class="ml-2 text-sm text-gray-700">I accept the <a href="#" class="text-market-orange hover:underline">Seller Terms & Conditions</a> *</span>
                            </label>
                            @error('terms_accepted')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                            
                            <label class="flex items-start">
                                <input type="checkbox" name="privacy_accepted" value="1" required class="mt-1 rounded border-gray-300 text-market-orange shadow-sm focus:border-market-orange focus:ring-market-orange">
                                <span class="ml-2 text-sm text-gray-700">I consent to the <a href="#" class="text-market-orange hover:underline">Privacy Policy</a> *</span>
                            </label>
                            @error('privacy_accepted')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('profile.edit') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                        <button type="submit" class="px-6 py-2 bg-market-orange text-white rounded-md hover:bg-orange-600">Submit Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
