<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Shop settings" :subtitle="$shop ? 'Update store details' : 'Create your shop'" />
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        <x-ui.card>
            <form class="space-y-5" method="POST" action="{{ $shop ? route('seller.shop.update') : route('seller.shop.store') }}" enctype="multipart/form-data">
                @csrf
                @if ($shop)
                    @method('PATCH')
                @endif

                <div>
                    <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Shop name</label>
                    <input name="name" value="{{ old('name', $shop->name ?? '') }}" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Description</label>
                    <textarea name="description" rows="4" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900">{{ old('description', $shop->description ?? '') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Phone</label>
                        <input name="phone" value="{{ old('phone', $shop->phone ?? '') }}" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">City</label>
                        <input name="city" value="{{ old('city', $shop->city ?? '') }}" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">Address</label>
                    <input name="address" value="{{ old('address', $shop->address ?? '') }}" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
                </div>

                @if($shop)
                <div class="border-t border-gray-100 dark:border-gray-800 pt-5">
                    <div class="text-sm font-bold mb-4">GCash Payment Settings</div>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">GCash Number</label>
                            <input name="gcash_number" value="{{ old('gcash_number', $shop->gcash_number ?? '') }}" placeholder="09XX XXX XXXX" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
                            <x-input-error :messages="$errors->get('gcash_number')" class="mt-2" />
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-300">GCash QR Code</label>
                            @if($shop->gcash_qr_path)
                                <div class="mt-2 mb-3">
                                    <img src="{{ asset('storage/' . $shop->gcash_qr_path) }}" alt="Current GCash QR" class="w-48 h-48 object-contain border border-gray-200 dark:border-gray-700 rounded-xl">
                                </div>
                            @endif
                            <input type="file" name="gcash_qr" accept="image/*" class="mt-1 w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Upload your GCash QR code for customers to scan</div>
                            <x-input-error :messages="$errors->get('gcash_qr')" class="mt-2" />
                        </div>
                    </div>
                </div>
                @endif

                <button class="w-full rounded-xl bg-market-orange px-4 py-3 text-sm font-bold text-white hover:bg-market-orange/90">
                    {{ $shop ? 'Save changes' : 'Create shop' }}
                </button>
            </form>
        </x-ui.card>
    </div>
</x-app-layout>

