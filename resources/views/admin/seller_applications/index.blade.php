<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="text-xs font-semibold text-gray-500">Admin</div>
                <h2 class="font-black text-xl text-gray-800 leading-tight">Seller Requests</h2>
            </div>
            <form method="GET" class="flex items-center gap-2">
                <select name="status" class="rounded-xl border-gray-200 text-sm focus:border-market-orange focus:ring-market-orange/20">
                    @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="rounded-xl bg-gray-900 px-3 py-2 text-sm font-bold text-white hover:bg-gray-800">Filter</button>
            </form>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="rounded-2xl bg-white shadow-sm overflow-hidden">
            <div class="divide-y divide-gray-100">
                @forelse ($applications as $app)
                    <a href="{{ route('admin.seller-applications.show', $app) }}" class="block px-6 py-4 hover:bg-gray-50">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-sm font-black text-gray-900">{{ $app->shop_name }}</div>
                                <div class="mt-1 text-xs text-gray-500">{{ $app->user->email ?? '' }} &middot; {{ $app->city ?? '—' }}</div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-700">
                                    {{ ucfirst($app->status) }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $app->created_at?->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-10 text-center text-sm text-gray-600">No applications.</div>
                @endforelse
            </div>
        </div>

        <div>{{ $applications->links() }}</div>
    </div>
</x-app-layout>

