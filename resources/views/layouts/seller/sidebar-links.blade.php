<nav class="px-3 py-3 space-y-4">

    <!-- Main Navigation -->
    <div class="space-y-1">

        <x-seller.nav-link 
            :href="route('home')" 
            :active="false"
        >
            <x-slot name="icon">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h18v18H3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9h18M9 21V9" />
                </svg>
            </x-slot>
            Marketplace
        </x-seller.nav-link>

        <x-seller.nav-link 
            :href="route('seller.dashboard')" 
            :active="request()->routeIs('seller.dashboard')"
        >
            <x-slot name="icon">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12 12 3l9 9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V9h6v12" />
                </svg>
            </x-slot>
            Dashboard
        </x-seller.nav-link>

        <x-seller.nav-link 
            :href="route('seller.products.index')" 
            :active="request()->routeIs('seller.products.*')"
        >
            <x-slot name="icon">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7H4l2-3h12l2 3Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v13h16V7" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 11h6" />
                </svg>
            </x-slot>
            Products
        </x-seller.nav-link>

        <x-seller.nav-link 
            :href="route('seller.orders.index')" 
            :active="request()->routeIs('seller.orders.*')"
        >
            <x-slot name="icon">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h10M7 16h10" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v14l-3-2-3 2-3-2-3 2-3-2V6Z" />
                </svg>
            </x-slot>
            Orders
        </x-seller.nav-link>

        <x-seller.nav-link 
            :href="route('seller.shop.edit')" 
            :active="request()->routeIs('seller.shop.*')"
        >
            <x-slot name="icon">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4 7v6c0 5 3.5 9 8 9s8-4 8-9V7l-8-4Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 15h4" />
                </svg>
            </x-slot>
            Shop settings
        </x-seller.nav-link>

        <x-seller.nav-link 
            :href="route('seller.profile.edit')" 
            :active="request()->routeIs('seller.profile.*')"
        >
            <x-slot name="icon">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 20c0-4 3.5-7 8-7s8 3 8 7" />
                </svg>
            </x-slot>
            Profile
        </x-seller.nav-link>

    </div>

</nav>