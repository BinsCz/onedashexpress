<x-profile-layout>
    <div class="flex items-center justify-between gap-3 mb-8">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-100 border border-orange-200 mb-2">
                <span class="text-xs font-bold text-market-red">👤 My Account</span>
            </div>
            <h1 class="text-3xl font-black tracking-tight text-market-red dark:text-red-400">Profile Settings</h1>
        </div>
        <a href="{{ route('home') }}" class="px-4 py-2 rounded-xl border-2 border-orange-200 text-sm font-bold text-market-red hover:bg-orange-50 hover:border-orange-300 transition-all duration-200">
            ← Back to shop
        </a>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        <!-- LEFT CARD -->
        <section class="lg:col-span-7">
            
            @if(!auth()->user()->isSeller() && !auth()->user()->sellerApplication)
                <!-- SELLER APPLICATION CARD -->
                <div class="group relative rounded-3xl border-2 border-orange-300 bg-gradient-to-br from-orange-50 via-red-50 to-orange-100 p-6 shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all duration-200 dark:from-orange-950/20 dark:to-gray-900 dark:border-orange-800 mb-8">
                    <div class="pointer-events-none absolute inset-0 rounded-3xl ring-2 ring-inset ring-orange-200/60 dark:ring-orange-800/40"></div>
                    
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center shadow-lg">
                                <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-black text-market-red dark:text-red-400">🛍️ Become a Seller</h3>
                            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300 font-medium">
                                Start your own business! Apply to become a seller and reach thousands of customers.
                            </p>
                            <a href="{{ route('seller.apply') }}" 
                               class="mt-4 inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-orange-500 to-red-500 px-6 py-3 text-sm font-black text-white shadow-lg hover:from-orange-600 hover:to-red-600 hover:shadow-xl hover:scale-105 transition-all duration-200">
                                Apply as Seller
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            @if(auth()->user()->sellerApplication)
                <!-- SELLER APPLICATION STATUS CARD -->
                <div class="group relative rounded-3xl border-2 border-orange-200 bg-white p-6 shadow-lg hover:shadow-xl hover:border-orange-300 transition-all duration-200 dark:border-gray-800 dark:bg-gray-900 mb-8">
                    <div class="pointer-events-none absolute inset-0 rounded-3xl ring-1 ring-inset ring-orange-100/40 dark:ring-gray-800/40"></div>
                    
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">Seller Application</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Status: 
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold
                                    @if(auth()->user()->sellerApplication->status === 'approved') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                                    @elseif(auth()->user()->sellerApplication->status === 'rejected') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
                                    @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                                    @endif">
                                    {{ ucfirst(auth()->user()->sellerApplication->status) }}
                                </span>
                            </p>
                            @if(auth()->user()->sellerApplication->admin_note)
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                    <strong>Admin Note:</strong> {{ auth()->user()->sellerApplication->admin_note }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
            
            @if(!auth()->user()->isRider() && !auth()->user()->riderProfile)
                <!-- RIDER APPLICATION CARD -->
                <div class="group relative rounded-3xl border-2 border-orange-300 bg-gradient-to-br from-orange-50 via-red-50 to-orange-100 p-6 shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all duration-200 dark:from-orange-950/20 dark:to-gray-900 dark:border-orange-800 mb-8">
                    <div class="pointer-events-none absolute inset-0 rounded-3xl ring-2 ring-inset ring-orange-200/60 dark:ring-orange-800/40"></div>
                    
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center shadow-lg">
                                <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-xl font-black text-market-red dark:text-red-400">⚡ Become a Delivery Rider</h3>
                            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300 font-medium">
                                Earn money by delivering orders in your area. Flexible schedule, competitive rates.
                            </p>
                            <a href="{{ route('profile.rider-application.create') }}" 
                               class="mt-4 inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-orange-500 to-red-500 px-6 py-3 text-sm font-black text-white shadow-lg hover:from-orange-600 hover:to-red-600 hover:shadow-xl hover:scale-105 transition-all duration-200">
                                Apply as Rider
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            @if(auth()->user()->riderProfile)
                <!-- RIDER APPLICATION STATUS CARD -->
                <div class="group relative rounded-3xl border-2 border-orange-200 bg-white p-6 shadow-lg hover:shadow-xl hover:border-orange-300 transition-all duration-200 dark:border-gray-800 dark:bg-gray-900 mb-8">
                    <div class="pointer-events-none absolute inset-0 rounded-3xl ring-1 ring-inset ring-orange-100/40 dark:ring-gray-800/40"></div>
                    
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <h3 class="text-lg font-extrabold text-gray-900 dark:text-gray-100">Rider Application</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Status: 
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold
                                    @if(auth()->user()->riderProfile->status === 'approved') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                                    @elseif(auth()->user()->riderProfile->status === 'rejected') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
                                    @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                                    @endif">
                                    {{ ucfirst(auth()->user()->riderProfile->status) }}
                                </span>
                            </p>
                            <a href="{{ route('profile.rider-application.status') }}" 
                               class="mt-4 inline-block rounded-2xl bg-gray-900 px-6 py-3 text-sm font-black text-white shadow-md transition hover:shadow-lg hover:bg-gray-800 dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-gray-200">
                                View Details →
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <div class="group relative rounded-3xl border-2 border-orange-200 bg-white p-6 shadow-lg hover:shadow-xl hover:border-orange-300 transition-all duration-200 dark:border-gray-800 dark:bg-gray-900">
                
                <div class="pointer-events-none absolute inset-0 rounded-3xl ring-1 ring-inset ring-orange-100/40 dark:ring-gray-800/40"></div>

                <div class="mb-6 flex items-center gap-2">
                    <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center">
                        <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="text-base font-black text-market-red dark:text-red-400">Basic Information</div>
                </div>

                <form method="POST" action="{{ route('market.profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <!-- AVATAR -->
                    <div class="flex items-center gap-5">
                        @if ($user->avatar_path)
                            <img src="{{ asset('storage/'.$user->avatar_path) }}"
                                 class="h-24 w-24 rounded-3xl object-cover ring-4 ring-orange-200 shadow-lg dark:ring-gray-700" />
                        @else
                            <div class="grid h-24 w-24 place-items-center rounded-3xl bg-gradient-to-br from-orange-100 to-red-100 text-market-red ring-4 ring-orange-200 shadow-lg dark:bg-gray-950 dark:ring-gray-700">
                                <span class="text-3xl font-black">
                                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                </span>
                            </div>
                        @endif

                        <div class="flex-1">
                            <label class="text-xs font-bold text-market-red dark:text-red-400">
                                Profile picture
                            </label>

                            <input type="file" name="avatar" accept="image/*"
                                   class="mt-2 w-full rounded-2xl border-2 border-orange-200 bg-white text-sm text-gray-900 shadow-sm file:mr-3 file:rounded-xl file:border-0 file:bg-gradient-to-r file:from-orange-500 file:to-red-500 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:from-orange-600 hover:file:to-red-600 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />

                            <x-input-error :messages="$errors->get('avatar')" class="mt-2" />

                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Max 5MB. Stored in storage/app/public/avatars.
                            </div>
                        </div>
                    </div>

                    <!-- INPUTS -->
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-bold text-market-red dark:text-red-400">Full name</label>
                            <input name="name" value="{{ old('name', $user->name) }}"
                                   class="mt-2 w-full rounded-2xl border-2 border-orange-200 bg-white text-sm shadow-sm focus:border-orange-400 focus:ring-2 focus:ring-orange-400 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <label class="text-xs font-bold text-market-red dark:text-red-400">Phone</label>
                            <input name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="mt-2 w-full rounded-2xl border-2 border-orange-200 bg-white text-sm shadow-sm focus:border-orange-400 focus:ring-2 focus:ring-orange-400 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-market-red dark:text-red-400">Email</label>
                        <input value="{{ $user->email }}" disabled
                               class="mt-2 w-full rounded-2xl border-gray-200 bg-gray-50 text-sm text-gray-600 shadow-inner dark:border-gray-800 dark:bg-gray-950 dark:text-gray-300" />
                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            To change email/password, use Dashboard → Profile page.
                        </div>
                    </div>

                    <button class="w-full rounded-2xl bg-gradient-to-r from-orange-500 to-red-500 px-4 py-3 text-sm font-black text-white shadow-lg hover:from-orange-600 hover:to-red-600 hover:shadow-xl hover:scale-105 transition-all duration-200">
                        💾 Save profile
                    </button>
                </form>
            </div>
        </section>

        <!-- RIGHT CARD -->
        <aside class="lg:col-span-5">
            <div class="group relative rounded-3xl border-2 border-orange-200 bg-white p-6 shadow-lg hover:shadow-xl hover:border-orange-300 transition-all duration-200 dark:border-gray-800 dark:bg-gray-900">

                <div class="pointer-events-none absolute inset-0 rounded-3xl ring-1 ring-inset ring-orange-100/40 dark:ring-gray-800/40"></div>

                <div class="mb-6 flex items-center gap-2">
                    <div class="h-8 w-8 rounded-xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center">
                        <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div class="text-base font-black text-market-red dark:text-red-400">Saved Address</div>
                </div>
                <p class="mb-4 text-xs text-gray-500 dark:text-gray-400">
                    Used as default in checkout.
                </p>

                <form method="POST" action="{{ route('market.profile.update') }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="text-xs font-bold text-market-red dark:text-red-400">Address</label>
                        <input name="address[line1]"
                               value="{{ old('address.line1', $user->address['line1'] ?? '') }}"
                               class="mt-2 w-full rounded-2xl border-2 border-orange-200 bg-white text-sm shadow-sm focus:border-orange-400 focus:ring-2 focus:ring-orange-400 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100"
                               placeholder="Street, building, barangay..." />
                        <x-input-error :messages="$errors->get('address.line1')" class="mt-2" />
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-bold text-market-red dark:text-red-400">City</label>
                            <input name="address[city]"
                                   value="{{ old('address.city', $user->address['city'] ?? '') }}"
                                   class="mt-2 w-full rounded-2xl border-2 border-orange-200 bg-white text-sm shadow-sm focus:border-orange-400 focus:ring-2 focus:ring-orange-400 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                        </div>

                        <div>
                            <label class="text-xs font-bold text-market-red dark:text-red-400">Notes</label>
                            <input name="address[notes]"
                                   value="{{ old('address.notes', $user->address['notes'] ?? '') }}"
                                   class="mt-2 w-full rounded-2xl border-2 border-orange-200 bg-white text-sm shadow-sm focus:border-orange-400 focus:ring-2 focus:ring-orange-400 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100"
                                   placeholder="Landmark, etc." />
                        </div>
                    </div>

                    <button class="w-full rounded-2xl bg-gradient-to-r from-orange-500 to-red-500 px-4 py-3 text-sm font-black text-white shadow-lg hover:from-orange-600 hover:to-red-600 hover:shadow-xl hover:scale-105 transition-all duration-200">
                        📍 Save address
                    </button>
                </form>
            </div>
        </aside>
    </div>
</x-profile-layout>
