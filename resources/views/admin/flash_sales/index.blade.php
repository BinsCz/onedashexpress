<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-black text-xl text-gray-800 leading-tight">Flash Sales</h2>
            <a href="{{ route('admin.flash-sales.create') }}" class="rounded-xl bg-market-orange px-4 py-2 text-sm font-bold text-white hover:bg-market-orange/90">Add</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />
            <div class="rounded-2xl bg-white shadow-sm overflow-hidden">
                <div class="divide-y divide-gray-100">
                    @foreach ($flashSales as $flash)
                        <a href="{{ route('admin.flash-sales.edit', $flash) }}" class="block px-6 py-4 hover:bg-gray-50">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="text-sm font-black">{{ $flash->product->name ?? 'Product' }}</div>
                                    <div class="text-xs text-gray-500">{{ $flash->product->shop->name ?? '' }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-black text-market-orange">₱{{ number_format((float) $flash->flash_price, 2) }}</div>
                                    <div class="text-xs text-gray-500">{{ $flash->starts_at->format('M d H:i') }} → {{ $flash->ends_at->format('M d H:i') }}</div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            <div>{{ $flashSales->links() }}</div>
        </div>
    </div>
</x-app-layout>

