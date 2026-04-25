<nav class="px-3 py-3 space-y-4">

    <!-- Main -->
    <div class="space-y-1">

        <x-rider.nav-link 
            :href="route('rider.dashboard')" 
            :active="request()->routeIs('rider.dashboard')"
        >
            <x-slot name="icon">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V21a1.5 1.5 0 0 1-1.5 1.5H4.5A1.5 1.5 0 0 1 3 21v-10.5Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 22.5V12h6v10.5" />
                </svg>
            </x-slot>
            Dashboard
        </x-rider.nav-link>

        <x-rider.nav-link 
            :href="route('rider.deliveries.index')" 
            :active="request()->routeIs('rider.deliveries.*')"
        >
            <x-slot name="icon">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h12v13H3V7Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10h4l2 3v7h-6V10Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 20a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 20a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z" />
                </svg>
            </x-slot>
            Deliveries
        </x-rider.nav-link>

        <x-rider.nav-link 
            :href="route('rider.map')" 
            :active="request()->routeIs('rider.map')"
        >
            <x-slot name="icon">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20.5 3.5 18V4.5L9 7l6-2.5 5.5 2.5V20.5L15 18l-6 2.5Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7v13.5" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 4.5V18" />
                </svg>
            </x-slot>
            Live Map
        </x-rider.nav-link>

    </div>

</nav>