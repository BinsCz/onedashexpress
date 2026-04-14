<nav class="px-3 py-3">
    <div class="space-y-1">
        <x-admin.nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
            <x-slot name="icon">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V21a1.5 1.5 0 0 1-1.5 1.5H4.5A1.5 1.5 0 0 1 3 21v-10.5Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 22.5V12h6v10.5" />
                </svg>
            </x-slot>
            Dashboard
        </x-admin.nav-link>

        <x-admin.nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
            <x-slot name="icon">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 4h10a2 2 0 0 1 2 2v14l-4-2-4 2-4-2-4 2V6a2 2 0 0 1 2-2Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 8h6M9 12h6" />
                </svg>
            </x-slot>
            Orders
        </x-admin.nav-link>

        <div class="pt-3">
            <div class="px-3 pb-2 text-xs font-bold uppercase tracking-wider text-gray-400">Management</div>

            <x-admin.nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                <x-slot name="icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </x-slot>
                Users
            </x-admin.nav-link>

            <x-admin.nav-link :href="route('admin.seller-applications.index')" :active="request()->routeIs('admin.seller-applications.*')">
                <x-slot name="icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 20a6 6 0 0 1 12 0" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 8h3M20.5 6.5v3" />
                    </svg>
                </x-slot>
                Seller Requests
            </x-admin.nav-link>

            <x-admin.nav-link :href="route('admin.shops.index')" :active="request()->routeIs('admin.shops.*')">
                <x-slot name="icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9 5 4h14l2 5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9v11a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 22V12h6v10" />
                    </svg>
                </x-slot>
                Shops
            </x-admin.nav-link>

            <x-admin.nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                <x-slot name="icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7H4l2-3h12l2 3Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v13h16V7" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 11h6" />
                    </svg>
                </x-slot>
                Products
            </x-admin.nav-link>

            <x-admin.nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                <x-slot name="icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h7v7H4V6Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 6h7v7h-7V6Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 15h7v7H4v-7Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 15h7v7h-7v-7Z" />
                    </svg>
                </x-slot>
                Categories
            </x-admin.nav-link>
        </div>

        <div class="pt-3">
            <div class="px-3 pb-2 text-xs font-bold uppercase tracking-wider text-gray-400">Promotions</div>

            <x-admin.nav-link :href="route('admin.flash-sales.index')" :active="request()->routeIs('admin.flash-sales.*')">
                <x-slot name="icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 3 4 14h7l-1 7 9-11h-7l1-7Z" />
                    </svg>
                </x-slot>
                Flash Sales
            </x-admin.nav-link>

            <x-admin.nav-link :href="route('admin.vouchers.index')" :active="request()->routeIs('admin.vouchers.*')">
                <x-slot name="icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 12a2 2 0 0 0 0-4V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v2a2 2 0 0 0 0 4 2 2 0 0 0 0 4v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2a2 2 0 0 0 0-4Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 9h.01M15 15h.01" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16l8-8" />
                    </svg>
                </x-slot>
                Vouchers
            </x-admin.nav-link>
        </div>
    </div>
</nav>
