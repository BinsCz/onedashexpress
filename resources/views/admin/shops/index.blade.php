<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-black text-xl text-gray-800 leading-tight">Shops</h2>
            <form method="GET" class="flex items-center gap-2">
                <input name="q" value="{{ $q }}" class="rounded-xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20" placeholder="Search shop" />
                <button class="rounded-xl bg-gray-900 px-3 py-2 text-sm font-bold text-white hover:bg-gray-800">Search</button>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />
            <div class="rounded-2xl bg-white shadow-sm overflow-hidden">
                <div class="divide-y divide-gray-100">
                    @foreach ($shops as $shop)
                        <a href="{{ route('admin.shops.show', $shop) }}" class="block px-6 py-4 hover:bg-gray-50">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="text-sm font-black">{{ $shop->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $shop->owner->email ?? '' }}</div>
                                </div>
                                <div class="text-xs font-semibold rounded-full bg-gray-100 px-3 py-1 text-gray-700">{{ $shop->is_active ? 'Active' : 'Inactive' }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            <div>{{ $shops->links() }}</div>
        </div>
    </div>
</x-app-layout>

