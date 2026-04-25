<!-- ✅ REQUIRED (put once in your layout <head>) -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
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

                <div class="hidden sm:block">
                    <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">Seller</div>
                    <div class="text-sm font-black text-gray-900 dark:text-gray-100">Manage your store</div>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-2">

                <!-- THEME -->
                <button type="button"
                    @click="$store?.theme?.toggle && $store.theme.toggle()"
                    class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white p-2 text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    🌙
                </button>

                <!-- ✅ DROPDOWN -->
                <div x-data="{ open: false }"
                     @keydown.escape.window="open = false"
                     class="relative">

                    <!-- BUTTON -->
                    <button type="button"
                        @click="open = !open"
                        class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-800">

                        @if (auth()->user()->avatar_path)
                            <img src="{{ asset('storage/'.auth()->user()->avatar_path) }}"
                                 class="h-7 w-7 rounded-full object-cover ring-2 ring-white/20"
                                 alt="Avatar" />
                        @else
                            <div class="grid h-7 w-7 place-items-center rounded-full bg-white/10 text-xs font-black">
                                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif

                        <span class="hidden sm:inline">{{ auth()->user()->name }}</span>

                        <svg class="h-4 w-4 opacity-80 transition-transform"
                             :class="{ 'rotate-180': open }"
                             viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"/>
                        </svg>
                    </button>

                    <!-- DROPDOWN PANEL -->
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

                        <!-- USER INFO -->
                        <div class="px-4 py-3">
                            <div class="truncate text-sm font-bold text-gray-900 dark:text-gray-100">
                                {{ auth()->user()->name }}
                            </div>
                            <div class="truncate text-xs text-gray-500 dark:text-gray-400">
                                {{ auth()->user()->email }}
                            </div>
                        </div>

                        <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

                        <!-- LINKS -->
                        <div class="py-2 text-sm">
                            <a href="{{ route('market.profile.edit') }}" class="block px-4 py-2 font-semibold hover:bg-gray-50 hover:text-market-orange dark:hover:bg-gray-800">
                                Profile
                            </a>
                            <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2 font-semibold hover:bg-gray-50 hover:text-market-orange dark:hover:bg-gray-800">
                                Dashboard
                            </a>
                            <a href="{{ route('seller.shop.edit') }}" class="block px-4 py-2 font-semibold hover:bg-gray-50 hover:text-market-orange dark:hover:bg-gray-800">
                                Shop
                            </a>
                            <a href="{{ route('seller.orders.index') }}" class="block px-4 py-2 font-semibold hover:bg-gray-50 hover:text-market-orange dark:hover:bg-gray-800">
                                Orders
                            </a>
                        </div>

                        <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

                        <!-- LOGOUT -->
                        <form method="POST" action="{{ route('logout') }}" class="p-2">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-xl bg-gray-900 px-4 py-2 text-left text-sm font-bold text-white hover:bg-gray-800">
                                Log out
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</header>