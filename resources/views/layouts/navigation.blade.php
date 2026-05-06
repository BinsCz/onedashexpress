<nav x-data="{ open: false, userMenu: false }"
     class="sticky top-0 z-40 bg-white/90 dark:bg-gray-900/90 backdrop-blur border-b border-gray-100 dark:border-gray-800">

    <!-- Primary Navigation -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Left side -->
            <div class="flex items-center gap-10">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                    <x-application-logo class="h-9 w-auto text-gray-800 dark:text-gray-100" />
                </a>

                <!-- Desktop Nav -->
                <div class="hidden sm:flex items-center space-x-6">

                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        Marketplace
                    </x-nav-link>

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @if (Auth::user()->isSeller())
                        <x-nav-link :href="route('seller.products.index')" :active="request()->routeIs('seller.products.*')">
                            Products
                        </x-nav-link>

                        <x-nav-link :href="route('seller.orders.index')" :active="request()->routeIs('seller.orders.*')">
                            Orders
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isAdmin())
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            Admin
                        </x-nav-link>

                        <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                            Categories
                        </x-nav-link>

                        <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                            Orders
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isRider())
                        <x-nav-link :href="route('rider.dashboard')" :active="request()->routeIs('rider.*')">
                            Deliveries
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <!-- Right side -->
            <div class="flex items-center gap-3">

                <x-notification-bell />

                <!-- Message Dropdown -->
                <x-message-dropdown :delivery-chats="$deliveryChats" />

                <!-- Theme Toggle -->
                <button @click="$store.theme.toggle()"
                        class="p-2 rounded-xl border border-gray-200 dark:border-gray-700
                               bg-white dark:bg-gray-900 text-gray-600 dark:text-gray-200
                               hover:bg-gray-50 dark:hover:bg-gray-800 transition">

                    <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 3v2M12 19v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M3 12h2M19 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                        <circle cx="12" cy="12" r="4"/>
                    </svg>

                    <svg class="h-5 w-5 hidden dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M21 12.79A9 9 0 1 1 11.21 3A7 7 0 0 0 21 12.79Z"/>
                    </svg>
                </button>

                <!-- Profile -->
                <div class="relative">

                    <button @click="userMenu = !userMenu"
                            class="flex items-center gap-2 px-3 py-2 rounded-xl bg-gradient-to-r from-orange-500 to-red-500 text-white hover:from-orange-600 hover:to-red-600 hover:shadow-lg hover:scale-105 transition-all duration-200">

                        @if (auth()->user()->avatar_path)
                            <img src="{{ asset('storage/'.auth()->user()->avatar_path) }}"
                                 class="h-7 w-7 rounded-full object-cover" />
                        @else
                            <div class="h-7 w-7 grid place-items-center rounded-full bg-white/10 text-xs font-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif

                        <span class="hidden sm:block text-sm font-medium">
                            {{ Auth::user()->name }}
                        </span>

                        <svg class="h-4 w-4 transition-transform"
                             :class="{ 'rotate-180': userMenu }"
                             viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                        </svg>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="userMenu"
                         x-transition
                         @click.outside="userMenu = false"
                         class="absolute right-0 mt-2 w-52 bg-white dark:bg-gray-900
                                border-2 border-orange-200 dark:border-gray-800
                                rounded-2xl shadow-xl overflow-hidden z-50">

                        <div class="px-4 py-3 border-b-2 border-orange-100 dark:border-gray-800">
                            <div class="text-sm font-bold text-market-red dark:text-red-400">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="text-xs text-gray-600 dark:text-gray-400 font-medium">
                                {{ Auth::user()->email }}
                            </div>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">
                            👤 Profile
                        </a>

                        <a href="{{ route('orders.index') }}"
                           class="block px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">
                            📦 My Orders
                        </a>

                        <a href="{{ route('wishlist.index') }}"
                           class="block px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">
                            ❤️ Wishlist
                        </a>

                        <a href="{{ route('dashboard') }}"
                           class="block px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">
                            🏠 Dashboard
                        </a>

                        <div class="border-t-2 border-orange-100 dark:border-gray-800 p-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full rounded-xl bg-market-red px-4 py-2.5 text-left text-sm font-black text-white hover:bg-red-700 hover:shadow-md transition-all">
                                    🚪 Log out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Mobile Button -->
                <button @click="open = !open"
                        class="sm:hidden p-2 rounded-xl border border-gray-200 dark:border-gray-700">

                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open }" stroke-linecap="round" stroke-linejoin="round"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{ 'hidden': !open }" stroke-linecap="round" stroke-linejoin="round"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-transition class="sm:hidden border-t border-gray-100 dark:border-gray-800">

        <div class="px-4 py-3 space-y-2">

            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                Marketplace
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            @if (Auth::user()->isSeller())
                <x-responsive-nav-link :href="route('seller.products.index')" :active="request()->routeIs('seller.products.*')">
                    Products
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('seller.orders.index')" :active="request()->routeIs('seller.orders.*')">
                    Orders
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    Admin
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->isRider())
                <x-responsive-nav-link :href="route('rider.dashboard')" :active="request()->routeIs('rider.*')">
                    Deliveries
                </x-responsive-nav-link>
            @endif

        </div>

    </div>
</nav>