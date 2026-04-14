<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-black text-xl text-gray-800 leading-tight">{{ $shop->name }}</h2>
            <a href="{{ route('admin.shops.index') }}" class="text-sm font-bold text-market-orange hover:underline">Back</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />

            <div class="rounded-2xl bg-white p-6 shadow-sm text-sm space-y-2">
                <div><span class="text-gray-500">Owner:</span> <span class="font-semibold">{{ $shop->owner->email ?? '' }}</span></div>
                <div><span class="text-gray-500">Active:</span> <span class="font-semibold">{{ $shop->is_active ? 'Yes' : 'No' }}</span></div>
                <div><span class="text-gray-500">Approved:</span> <span class="font-semibold">{{ $shop->approved_at ? $shop->approved_at->format('M d, Y') : '—' }}</span></div>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <div class="text-sm font-black">Activate / Deactivate</div>
                <form method="POST" action="{{ route('admin.shops.update', $shop) }}" class="mt-4 flex gap-3">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="is_active" value="0" />
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-gray-300 text-market-orange focus:ring-market-orange/30" @checked($shop->is_active) />
                        <span class="text-sm font-semibold text-gray-700">Active</span>
                    </label>
                    <button class="ml-auto rounded-2xl bg-gray-900 px-4 py-3 text-sm font-black text-white hover:bg-gray-800">Save</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

