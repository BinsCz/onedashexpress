<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-gray-500">Seller Application</div>
                <h2 class="font-black text-xl text-gray-800 leading-tight">{{ $application->shop_name }}</h2>
            </div>
            <a href="{{ route('admin.seller-applications.index') }}" class="text-sm font-bold text-market-orange hover:underline">Back</a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid gap-6 lg:grid-cols-12">
            <section class="lg:col-span-8 space-y-6">
                
                <!-- Owner Information -->
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-black mb-4">👤 Owner / Representative Information</h3>
                    <dl class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-gray-500">Full Name</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->full_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Gender</dt>
                            <dd class="font-semibold text-gray-900">{{ ucfirst($application->gender) }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Date of Birth</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->date_of_birth?->format('M d, Y') }} ({{ $application->date_of_birth?->age }} years old)</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Mobile Number</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->mobile_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Email</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->email }}</dd>
                        </div>
                        <div class="col-span-2">
                            <dt class="text-gray-500">Home Address</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->home_address }}</dd>
                        </div>
                        @if($application->profile_photo)
                        <div class="col-span-2">
                            <dt class="text-gray-500 mb-2">Profile Photo</dt>
                            <img src="{{ Storage::url($application->profile_photo) }}" alt="Profile" class="w-32 h-32 object-cover rounded-lg">
                        </div>
                        @endif
                    </dl>
                </div>

                <!-- Store Information -->
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-black mb-4">🏪 Store / Business Information</h3>
                    <dl class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-gray-500">Store Name</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->shop_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Business Type</dt>
                            <dd class="font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $application->business_type)) }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Category</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->category }}</dd>
                        </div>
                        <div class="col-span-2">
                            <dt class="text-gray-500">Description</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->description }}</dd>
                        </div>
                        @if($application->store_logo)
                        <div>
                            <dt class="text-gray-500 mb-2">Store Logo</dt>
                            <img src="{{ Storage::url($application->store_logo) }}" alt="Logo" class="w-24 h-24 object-cover rounded-lg">
                        </div>
                        @endif
                        @if($application->store_banner)
                        <div>
                            <dt class="text-gray-500 mb-2">Store Banner</dt>
                            <img src="{{ Storage::url($application->store_banner) }}" alt="Banner" class="w-full h-32 object-cover rounded-lg">
                        </div>
                        @endif
                        <div class="col-span-2">
                            <dt class="text-gray-500">Business Address</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->address }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">City</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->city }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Province</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->province ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Operating Hours</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->operating_hours ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Pickup Address</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->pickup_address ?? 'Same as business address' }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Verification Documents -->
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-black mb-4">📄 Verification / Legal Documents</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        @if($application->government_id)
                        <div>
                            <dt class="text-gray-500 mb-2">Government ID</dt>
                            <a href="{{ Storage::url($application->government_id) }}" target="_blank" class="text-market-orange hover:underline">View Document</a>
                        </div>
                        @endif
                        @if($application->business_permit)
                        <div>
                            <dt class="text-gray-500 mb-2">Business Permit</dt>
                            <a href="{{ Storage::url($application->business_permit) }}" target="_blank" class="text-market-orange hover:underline">View Document</a>
                        </div>
                        @endif
                        @if($application->tax_id)
                        <div>
                            <dt class="text-gray-500 mb-2">BIR / Tax ID</dt>
                            <a href="{{ Storage::url($application->tax_id) }}" target="_blank" class="text-market-orange hover:underline">View Document</a>
                        </div>
                        @endif
                        @if($application->dti_sec_registration)
                        <div>
                            <dt class="text-gray-500 mb-2">DTI / SEC Registration</dt>
                            <a href="{{ Storage::url($application->dti_sec_registration) }}" target="_blank" class="text-market-orange hover:underline">View Document</a>
                        </div>
                        @endif
                        @if($application->proof_of_address)
                        <div>
                            <dt class="text-gray-500 mb-2">Proof of Address</dt>
                            <a href="{{ Storage::url($application->proof_of_address) }}" target="_blank" class="text-market-orange hover:underline">View Document</a>
                        </div>
                        @endif
                        @if($application->bank_statement)
                        <div>
                            <dt class="text-gray-500 mb-2">Bank Statement</dt>
                            <a href="{{ Storage::url($application->bank_statement) }}" target="_blank" class="text-market-orange hover:underline">View Document</a>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Payout Information -->
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-black mb-4">💳 Payout / Payment Information</h3>
                    <dl class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-gray-500">Bank Name</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->bank_name ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Account Name</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->account_name ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Account Number</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->account_number ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">eWallet Type</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->ewallet_type ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">eWallet Number</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->ewallet_number ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Delivery Settings -->
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-black mb-4">🚚 Selling / Delivery Settings</h3>
                    <dl class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-gray-500">Shipping Method</dt>
                            <dd class="font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $application->shipping_method)) }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Delivery Radius</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->delivery_radius ? $application->delivery_radius . ' km' : '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">COD Available</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->cod_available ? 'Yes' : 'No' }}</dd>
                        </div>
                        <div class="col-span-2">
                            <dt class="text-gray-500">Return Policy</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->return_policy ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Application Info -->
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-black mb-4">Application Status</h3>
                    <dl class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-gray-500">Status</dt>
                            <dd>
                                <span class="rounded-full px-3 py-1 text-xs font-black
                                    @if($application->status === 'approved') bg-green-100 text-green-800
                                    @elseif($application->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Submitted</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->created_at?->format('M d, Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Reviewed</dt>
                            <dd class="font-semibold text-gray-900">{{ $application->reviewed_at?->format('M d, Y H:i') ?? '—' }}</dd>
                        </div>
                    </dl>
                    
                    @if($application->admin_note)
                    <div class="mt-4 rounded-2xl bg-gray-50 p-4 text-sm">
                        <div class="font-black text-gray-900">Admin Note</div>
                        <div class="mt-2 text-gray-700 whitespace-pre-line">{{ $application->admin_note }}</div>
                    </div>
                    @endif
                </div>

            </section>

            <aside class="lg:col-span-4">
                <div class="rounded-2xl bg-white p-6 shadow-sm sticky top-6">
                    <div class="text-sm font-black">Review Application</div>

                    @if($application->status !== 'pending')
                        <div class="mt-3 rounded-2xl bg-gray-50 p-4 text-sm text-gray-700">
                            This application has already been reviewed.
                        </div>
                    @else
                        <form method="POST" action="{{ route('admin.seller-applications.update', $application) }}" class="mt-4 space-y-3">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="text-xs font-semibold text-gray-600">Admin Note (optional)</label>
                                <textarea name="admin_note" rows="4" class="mt-1 w-full rounded-2xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" placeholder="Reason / next steps...">{{ old('admin_note') }}</textarea>
                                <x-input-error :messages="$errors->get('admin_note')" class="mt-2" />
                            </div>

                            <div class="grid gap-3">
                                <button name="action" value="approve" class="rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white hover:bg-market-orange/90">
                                    ✅ Approve Application
                                </button>
                                <button name="action" value="reject" class="rounded-2xl border border-gray-200 bg-white px-4 py-3 text-sm font-black text-gray-900 hover:bg-gray-50">
                                    ❌ Decline Application
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
