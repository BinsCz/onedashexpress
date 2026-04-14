<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Products" subtitle="Manage listings and inventory">
            <x-slot name="actions">
                <a href="{{ route('seller.products.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-market-orange px-4 py-2 text-sm font-bold text-white hover:bg-market-orange/90">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                    </svg>
                    Add product
                </a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        <x-ui.card padding="p-4">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap gap-2">
                    @php
                        $tabs = [
                            '' => 'All',
                            'active' => 'Active',
                            'inactive' => 'Inactive',
                        ];
                    @endphp

                    @foreach ($tabs as $key => $label)
                        @php
                            $isActive = ($status ?? '') === $key;
                            $href = request()->fullUrlWithQuery(['status' => $key, 'page' => null]);
                        @endphp
                        <a href="{{ $href }}" class="{{ $isActive ? 'bg-gray-900 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700' }} inline-flex items-center rounded-xl px-3 py-2 text-sm font-semibold transition">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" class="flex w-full flex-col gap-2 sm:flex-row sm:items-center lg:w-auto">
                    <input name="q" value="{{ $q ?? '' }}" placeholder="Search products…" class="w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900 dark:placeholder:text-gray-500" />
                    <select name="category_id" class="w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900 lg:w-56">
                        <option value="">All categories</option>
                        @foreach (($categories ?? collect()) as $cat)
                            <option value="{{ $cat->id }}" @selected(($categoryId ?? null) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-xl bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">Apply</button>
                    @if (($q ?? '') !== '' || ($status ?? '') !== '' || ($categoryId ?? null))
                        <a href="{{ route('seller.products.index') }}" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">Clear</a>
                    @endif
                </form>
            </div>
        </x-ui.card>

        <x-ui.card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-xs font-bold text-gray-600 dark:bg-gray-950 dark:text-gray-300">
                        <tr>
                            <th class="px-6 py-3 text-left">Product</th>
                            <th class="px-6 py-3 text-left">Category</th>
                            <th class="px-6 py-3 text-left">Price</th>
                            <th class="px-6 py-3 text-left">Stock</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($products as $product)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-12 w-12 overflow-hidden rounded-xl bg-gray-100 ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                                            @if ($product->thumbnail_path)
                                                <img src="{{ asset('storage/'.$product->thumbnail_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover" loading="lazy" />
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold text-gray-900 dark:text-gray-100">{{ $product->name }}</div>
                                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Updated {{ $product->updated_at?->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $product->category?->name ?? '—' }}</td>
                                <td class="px-6 py-4 font-bold text-market-orange">&#8369;{{ number_format((float) $product->price, 2) }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold">{{ (int) $product->stock }}</div>
                                    @if ((int) $product->stock <= 5)
                                        <div class="mt-1 text-xs text-amber-700 dark:text-amber-200">Low stock</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($product->is_active)
                                        <x-ui.badge variant="success">Active</x-ui.badge>
                                    @else
                                        <x-ui.badge>Draft</x-ui.badge>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('seller.products.edit', $product) }}" class="text-sm font-bold text-gray-900 hover:text-market-orange dark:text-gray-100">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-0">
                                    <x-ui.empty-state title="No products yet" description="Create your first product to start selling.">
                                        <x-slot name="actions">
                                            <a href="{{ route('seller.products.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-market-orange px-4 py-2 text-sm font-bold text-white hover:bg-market-orange/90">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                                                </svg>
                                                Add product
                                            </a>
                                        </x-slot>
                                    </x-ui.empty-state>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <div>{{ $products->links() }}</div>
    </div>
</x-app-layout>
