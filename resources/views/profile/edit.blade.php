<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(!auth()->user()->isSeller() && !auth()->user()->sellerApplication)
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        <h3 class="text-lg font-medium text-gray-900">Become a Seller</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Start your own business! Apply to become a seller and reach thousands of customers.
                        </p>
                        <div class="mt-4">
                            <a href="{{ route('seller.apply') }}" class="inline-flex items-center px-4 py-2 bg-market-orange border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-600">
                                Apply as Seller
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            @if(auth()->user()->sellerApplication)
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        <h3 class="text-lg font-medium text-gray-900">Seller Application</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            You have submitted a seller application. 
                            <span class="font-semibold">Status: 
                                <span class="px-2 py-1 text-xs rounded-full
                                    @if(auth()->user()->sellerApplication->status === 'approved') bg-green-100 text-green-800
                                    @elseif(auth()->user()->sellerApplication->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst(auth()->user()->sellerApplication->status) }}
                                </span>
                            </span>
                        </p>
                        @if(auth()->user()->sellerApplication->admin_note)
                            <p class="mt-2 text-sm text-gray-600"><strong>Admin Note:</strong> {{ auth()->user()->sellerApplication->admin_note }}</p>
                        @endif
                    </div>
                </div>
            @endif
            
            @if(!auth()->user()->isRider() && !auth()->user()->riderProfile)
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        <h3 class="text-lg font-medium text-gray-900">Become a Delivery Rider</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Want to earn money as a delivery rider? Apply now and start delivering orders in your area.
                        </p>
                        <div class="mt-4">
                            <a href="{{ route('profile.rider-application.create') }}" class="inline-flex items-center px-4 py-2 bg-market-orange border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-600">
                                Apply as Rider
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            @if(auth()->user()->riderProfile)
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        <h3 class="text-lg font-medium text-gray-900">Rider Application</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            You have submitted a rider application. 
                            <span class="font-semibold">Status: 
                                <span class="px-2 py-1 text-xs rounded-full
                                    @if(auth()->user()->riderProfile->status === 'approved') bg-green-100 text-green-800
                                    @elseif(auth()->user()->riderProfile->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst(auth()->user()->riderProfile->status) }}
                                </span>
                            </span>
                        </p>
                        <div class="mt-4">
                            <a href="{{ route('profile.rider-application.status') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                View Application Status
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
