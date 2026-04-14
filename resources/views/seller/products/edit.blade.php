<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Edit product" :subtitle="$product->name">
            <x-slot name="actions">
                <a href="{{ route('seller.products.index') }}" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    Back
                </a>
                <form method="POST" action="{{ route('seller.products.destroy', $product) }}" onsubmit="return confirm('Delete this product? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button class="rounded-xl border border-red-200 bg-white px-4 py-2 text-sm font-bold text-red-700 hover:bg-red-50 dark:border-red-700/40 dark:bg-gray-900 dark:text-red-200 dark:hover:bg-red-900/20">
                        Delete
                    </button>
                </form>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        <x-ui.card>
            <form method="POST" action="{{ route('seller.products.update', $product) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')
                @include('seller.products.partials.form', ['product' => $product])
                <button class="w-full rounded-xl bg-market-orange px-4 py-3 text-sm font-bold text-white hover:bg-market-orange/90">Save changes</button>
            </form>
        </x-ui.card>
    </div>
</x-app-layout>
