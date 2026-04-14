<x-market-layout>
    <div class="flex items-center justify-between gap-3">
        <div>
            <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Seller</div>
            <h1 class="text-lg font-black">Become a Seller</h1>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-market-orange hover:underline">Back</a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <section class="lg:col-span-7">
            <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <div class="text-sm font-black">Application form</div>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Fill out your shop details. Admin will review your request.</p>

                <form method="POST" action="{{ route('seller.apply.store') }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Shop name</label>
                        <input name="shop_name" value="{{ old('shop_name', $application->shop_name ?? '') }}" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" placeholder="e.g. Orange Mart" />
                        <x-input-error :messages="$errors->get('shop_name')" class="mt-2" />
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Description (optional)</label>
                        <textarea name="description" rows="4" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" placeholder="Tell customers what you sell...">{{ old('description', $application->description ?? '') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Phone (optional)</label>
                            <input name="phone" value="{{ old('phone', $application->phone ?? auth()->user()->phone) }}" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">City</label>
                            <input name="city" value="{{ old('city', $application->city ?? (auth()->user()->address['city'] ?? '')) }}" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                            <x-input-error :messages="$errors->get('city')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Address</label>
                        <input name="address" value="{{ old('address', $application->address ?? (auth()->user()->address['line1'] ?? '')) }}" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" placeholder="Street, building, barangay..." />
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>

                    <button class="w-full rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white hover:bg-market-orange/90">
                        Submit application
                    </button>
                </form>
            </div>
        </section>

        <aside class="lg:col-span-5">
            <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <div class="text-sm font-black">Status</div>

                @if (! $application)
                    <div class="mt-3 rounded-2xl bg-gray-50 p-4 text-sm text-gray-700 dark:bg-gray-950 dark:text-gray-300">
                        <div class="font-semibold">Not submitted</div>
                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Submit the form to request seller access.</div>
                    </div>
                @elseif ($application->status === 'pending')
                    <div class="mt-3 rounded-2xl border border-orange-200 bg-orange-50 p-4 text-sm text-gray-900 dark:border-orange-400/40 dark:bg-orange-500/10 dark:text-gray-100">
                        <div class="font-black text-market-orange">Pending review</div>
                        <div class="mt-1 text-xs text-gray-600 dark:text-gray-300">We'll notify you after admin review.</div>
                    </div>
                @elseif ($application->status === 'approved')
                    <div class="mt-3 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-gray-900 dark:border-green-400/40 dark:bg-green-500/10 dark:text-gray-100">
                        <div class="font-black text-green-700 dark:text-green-300">Approved</div>
                        <div class="mt-1 text-xs text-gray-600 dark:text-gray-300">You can now access the Seller Dashboard.</div>
                        <a href="{{ route('seller.dashboard') }}" class="mt-3 inline-flex rounded-2xl bg-gray-900 px-4 py-2 text-xs font-black text-white hover:bg-gray-800">
                            Go to Seller Dashboard
                        </a>
                    </div>
                @else
                    <div class="mt-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-gray-900 dark:border-red-400/40 dark:bg-red-500/10 dark:text-gray-100">
                        <div class="font-black text-red-700 dark:text-red-300">Declined</div>
                        <div class="mt-1 text-xs text-gray-600 dark:text-gray-300">You may edit and resubmit your application.</div>
                        @if ($application->admin_note)
                            <div class="mt-3 rounded-xl bg-white/70 p-3 text-xs text-gray-700 dark:bg-gray-900/70 dark:text-gray-300">
                                <div class="font-bold text-gray-900 dark:text-gray-100">Admin note</div>
                                <div class="mt-1">{{ $application->admin_note }}</div>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="mt-5 text-xs text-gray-500 dark:text-gray-400">
                    Approval grants seller access and creates your shop profile.
                </div>
            </div>
        </aside>
    </div>
</x-market-layout>
