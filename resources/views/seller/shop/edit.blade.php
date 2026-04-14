<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Shop settings" :subtitle="$shop ? 'Update store details' : 'Create your shop'" />
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        <x-ui.card>
            <form class="space-y-5" method="POST" action="{{ $shop ? route('seller.shop.update') : route('seller.shop.store') }}">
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

                <button class="w-full rounded-xl bg-market-orange px-4 py-3 text-sm font-bold text-white hover:bg-market-orange/90">
                    {{ $shop ? 'Save changes' : 'Create shop' }}
                </button>
            </form>
        </x-ui.card>
    </div>
</x-app-layout>

