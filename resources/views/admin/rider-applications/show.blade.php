<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Rider Application Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-6">
                    
                    <!-- Status Badge -->
                    <div class="flex items-center justify-between">
                        <span class="px-4 py-2 text-sm font-semibold rounded-full 
                            @if($riderApplication->status === 'approved') bg-green-100 text-green-800
                            @elseif($riderApplication->status === 'rejected') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ ucfirst($riderApplication->status) }}
                        </span>
                        <span class="text-sm text-gray-500">Applied: {{ $riderApplication->created_at->format('M d, Y h:i A') }}</span>
                    </div>

                    <!-- Personal Information -->
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-bold mb-3">Personal Information</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div><strong>Full Name:</strong> {{ $riderApplication->full_name }}</div>
                            <div><strong>Gender:</strong> {{ ucfirst($riderApplication->gender) }}</div>
                            <div><strong>Date of Birth:</strong> {{ $riderApplication->date_of_birth->format('M d, Y') }} ({{ $riderApplication->age }} years old)</div>
                            <div><strong>Civil Status:</strong> {{ ucfirst($riderApplication->civil_status) }}</div>
                            <div><strong>Nationality:</strong> {{ $riderApplication->nationality }}</div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-bold mb-3">Contact Information</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div><strong>Email:</strong> {{ $riderApplication->user->email }}</div>
                            <div><strong>Mobile:</strong> {{ $riderApplication->mobile_number }}</div>
                            @if($riderApplication->alternate_contact)
                                <div><strong>Alternate Contact:</strong> {{ $riderApplication->alternate_contact }}</div>
                            @endif
                            <div class="col-span-2">
                                <strong>Address:</strong> 
                                {{ $riderApplication->current_address['street'] }}, 
                                {{ $riderApplication->current_address['city'] }}, 
                                {{ $riderApplication->current_address['province'] }} 
                                {{ $riderApplication->current_address['zip'] }}
                            </div>
                        </div>
                    </div>

                    <!-- Identification -->
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-bold mb-3">Identification</h3>
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div><strong>ID Type:</strong> {{ ucfirst(str_replace('_', ' ', $riderApplication->id_type)) }}</div>
                            <div><strong>ID Number:</strong> {{ $riderApplication->id_number }}</div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <strong>ID Front:</strong>
                                <img src="{{ Storage::url($riderApplication->id_front_image) }}" alt="ID Front" class="mt-2 rounded border">
                            </div>
                            <div>
                                <strong>ID Back:</strong>
                                <img src="{{ Storage::url($riderApplication->id_back_image) }}" alt="ID Back" class="mt-2 rounded border">
                            </div>
                            <div>
                                <strong>Selfie with ID:</strong>
                                <img src="{{ Storage::url($riderApplication->selfie_with_id) }}" alt="Selfie" class="mt-2 rounded border">
                            </div>
                        </div>
                    </div>

                    <!-- Vehicle Information -->
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-bold mb-3">Vehicle Information</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div><strong>Type:</strong> {{ ucfirst($riderApplication->vehicle_type) }}</div>
                            <div><strong>Brand:</strong> {{ $riderApplication->vehicle_brand }}</div>
                            <div><strong>Model:</strong> {{ $riderApplication->vehicle_model }}</div>
                            <div><strong>Color:</strong> {{ $riderApplication->vehicle_color }}</div>
                            @if($riderApplication->plate_number)
                                <div><strong>Plate Number:</strong> {{ $riderApplication->plate_number }}</div>
                            @endif
                            @if($riderApplication->license_number)
                                <div><strong>License Number:</strong> {{ $riderApplication->license_number }}</div>
                                <div><strong>License Expiry:</strong> {{ $riderApplication->license_expiry?->format('M d, Y') }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- Emergency Contact -->
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-bold mb-3">Emergency Contact</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div><strong>Name:</strong> {{ $riderApplication->emergency_contact['name'] }}</div>
                            <div><strong>Relationship:</strong> {{ $riderApplication->emergency_contact['relationship'] }}</div>
                            <div><strong>Contact:</strong> {{ $riderApplication->emergency_contact['contact'] }}</div>
                            @if(!empty($riderApplication->emergency_contact['address']))
                                <div><strong>Address:</strong> {{ $riderApplication->emergency_contact['address'] }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- Work Information -->
                    <div class="border-b pb-4">
                        <h3 class="text-lg font-bold mb-3">Work Information</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div><strong>Preferred Area:</strong> {{ $riderApplication->preferred_area }}</div>
                            <div><strong>Employment Type:</strong> {{ ucfirst($riderApplication->employment_type) }}</div>
                            <div><strong>Has Experience:</strong> {{ $riderApplication->has_experience ? 'Yes' : 'No' }}</div>
                            @if($riderApplication->has_experience && $riderApplication->years_experience)
                                <div><strong>Years of Experience:</strong> {{ $riderApplication->years_experience }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- Approval Form -->
                    @if($riderApplication->status === 'pending')
                        <form method="POST" action="{{ route('admin.rider-applications.update', $riderApplication) }}" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            
                            <div>
                                <label class="block text-sm font-medium mb-2">Decision</label>
                                <select name="status" class="border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full" required>
                                    <option value="">Select Decision</option>
                                    <option value="approved">Approve</option>
                                    <option value="rejected">Reject</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Rejection Reason (if rejecting)</label>
                                <textarea name="rejection_reason" rows="3" class="border-gray-300 focus:border-market-orange focus:ring-market-orange rounded-md shadow-sm w-full"></textarea>
                            </div>

                            <div class="flex gap-4">
                                <button type="submit" class="bg-market-orange text-white px-6 py-2 rounded-lg hover:bg-orange-600">
                                    Submit Decision
                                </button>
                                <a href="{{ route('admin.rider-applications.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                                    Back to List
                                </a>
                            </div>
                        </form>
                    @else
                        <div class="flex gap-4">
                            <a href="{{ route('admin.rider-applications.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400">
                                Back to List
                            </a>
                        </div>
                        @if($riderApplication->status === 'rejected' && $riderApplication->rejection_reason)
                            <div class="bg-red-50 border border-red-200 rounded p-4">
                                <strong>Rejection Reason:</strong> {{ $riderApplication->rejection_reason }}
                            </div>
                        @endif
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
