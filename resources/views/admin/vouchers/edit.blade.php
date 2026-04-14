<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-black text-xl text-gray-800 leading-tight">Edit Voucher</h2>
            <form method="POST" action="{{ route('admin.vouchers.destroy', $voucher) }}">
                @csrf
                @method('DELETE')
                <button class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50">Delete</button>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />
            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('admin.vouchers.update', $voucher) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    @include('admin.vouchers.partials.form', ['voucher' => $voucher])
                    <button class="w-full rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white hover:bg-market-orange/90">Save</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

