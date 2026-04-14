<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-black text-xl text-gray-800 leading-tight">Vouchers</h2>
            <a href="{{ route('admin.vouchers.create') }}" class="rounded-xl bg-market-orange px-4 py-2 text-sm font-bold text-white hover:bg-market-orange/90">Add</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />
            <div class="rounded-2xl bg-white shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-xs font-bold text-gray-600">
                            <tr>
                                <th class="px-6 py-3 text-left">Code</th>
                                <th class="px-6 py-3 text-left">Type</th>
                                <th class="px-6 py-3 text-left">Value</th>
                                <th class="px-6 py-3 text-left">Used</th>
                                <th class="px-6 py-3 text-left">Active</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($vouchers as $voucher)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-mono text-xs">{{ $voucher->code }}</td>
                                    <td class="px-6 py-4">{{ $voucher->type }}</td>
                                    <td class="px-6 py-4">{{ $voucher->type === 'fixed' ? '₱' : '' }}{{ $voucher->value }}{{ $voucher->type === 'percent' ? '%' : '' }}</td>
                                    <td class="px-6 py-4">{{ (int) $voucher->used_count }}</td>
                                    <td class="px-6 py-4">{{ $voucher->is_active ? 'Yes' : 'No' }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('admin.vouchers.edit', $voucher) }}" class="font-bold hover:text-market-orange">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $vouchers->links() }}</div>
        </div>
    </div>
</x-app-layout>

