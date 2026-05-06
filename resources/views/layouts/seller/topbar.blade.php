<style>
    [x-cloak] { display: none !important; }
</style>

<header class="sticky top-0 z-30 border-b border-gray-100 bg-white/90 backdrop-blur dark:border-gray-800 dark:bg-gray-900/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-3">

            <!-- LEFT -->
            <div class="flex items-center gap-3">
                <button type="button"
                    @click="sidebarOpen = true"
                    class="lg:hidden rounded-xl p-2 text-gray-600 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Logo -->
                <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2.5">
                    <div class="grid h-11 w-11 place-items-center rounded-full bg-market-orange text-white shadow-sm">
                        <span class="text-base font-black">OD</span>
                    </div>
                    <div>
                        <div class="text-base font-bold leading-tight text-gray-900 dark:text-gray-100">OneDash</div>
                        <div class="text-xs text-gray-500 leading-tight dark:text-gray-400">Local Marketplace</div>
                    </div>
                </a>
            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-2">

                <!-- Theme Toggle -->
                <button type="button"
                    @click="$store?.theme?.toggle && $store.theme.toggle()"
                    class="inline-flex items-center justify-center rounded-full p-2.5 text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800 transition">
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

                <!-- Message Icon -->
                <button type="button"
                    class="inline-flex items-center justify-center rounded-full p-2.5 text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800 transition">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </button>

                <!-- User Dropdown -->
                <div x-data="{ open: false }"
                     @keydown.escape.window="open = false"
                     class="relative">

                    <!-- Button -->
                    <button type="button"
                        @click="open = !open"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-red-500 px-3 py-2 text-sm font-semibold text-white hover:from-orange-600 hover:to-red-600 hover:shadow-lg hover:scale-105 transition-all duration-200">

                        @if (auth()->user()->avatar_path)
                            <img src="{{ asset('storage/'.auth()->user()->avatar_path) }}"
                                 class="h-6 w-6 rounded-full object-cover"
                                 alt="Avatar" />
                        @else
                            <div class="grid h-6 w-6 place-items-center rounded-full bg-white/10 text-xs font-black">
                                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif

                        <span class="hidden sm:inline">My Account</span>

                        <svg class="h-4 w-4 opacity-80 transition-transform"
                             :class="{ 'rotate-180': open }"
                             viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"/>
                        </svg>
                    </button>

                    <!-- Dropdown Panel -->
                    <div x-cloak
                        x-show="open"
                        @click.outside="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 z-50 mt-2 w-56 max-w-[calc(100vw-2rem)] origin-top-right overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-lg ring-1 ring-black/5 dark:border-gray-800 dark:bg-gray-900">

                        <!-- User Info -->
                        <div class="px-4 py-3">
                            <div class="truncate text-sm font-bold text-gray-900 dark:text-gray-100">
                                {{ auth()->user()->name }}
                            </div>
                            <div class="truncate text-xs text-gray-500 dark:text-gray-400">
                                {{ auth()->user()->email }}
                            </div>
                        </div>

                        <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

                        <!-- Links -->
                        <div class="py-2 text-sm">
                            <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2 font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">
                                Dashboard
                            </a>
                            <a href="{{ route('seller.shop.edit') }}" class="block px-4 py-2 font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">
                                Shop
                            </a>
                            <a href="{{ route('seller.orders.index') }}" class="block px-4 py-2 font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">
                                Orders
                            </a>
                        </div>

                        <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}" class="p-2">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-xl bg-market-red px-4 py-2 text-left text-sm font-bold text-white hover:bg-red-700 hover:shadow-md transition-all">
                                Log out
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</header>