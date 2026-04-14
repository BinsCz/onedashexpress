<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Add product" subtitle="Create a new listing">
            <x-slot name="actions">
                <a href="{{ route('seller.products.index') }}" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    Back
                </a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        <x-ui.card>
            <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @include('seller.products.partials.form', ['product' => null])
                <button class="w-full rounded-xl bg-market-orange px-4 py-3 text-sm font-bold text-white hover:bg-market-orange/90">Create product</button>
            </form>
        </x-ui.card>
    </div>
</x-app-layout>
