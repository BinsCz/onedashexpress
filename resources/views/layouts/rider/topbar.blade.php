<!-- Add this in your <head> if not yet included -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<style>
    [x-cloak] { display: none !important; }
</style>

<header x-data="{ sidebarOpen: false }"
    class="sticky top-0 z-30 border-b border-gray-100 bg-white/90 backdrop-blur dark:border-gray-800 dark:bg-gray-900/80">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-3">

            <!-- LEFT -->
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true"
                    class="lg:hidden rounded-xl p-2 text-gray-600 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="hidden sm:block">
                    <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                        Rider Console
                    </div>
                    <div class="text-sm font-black text-gray-900 dark:text-gray-100">
                        Manage your deliveries
                    </div>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-2">

                <!-- THEME TOGGLE -->
                <button type="button" @click="$store.theme?.toggle()"
                    class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white p-2 text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">

                    <!-- Light -->
                    <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3v2M12 19v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M3 12h2M19 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                        <circle cx="12" cy="12" r="4" />
                    </svg>

                    <!-- Dark -->
                    <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
                    </svg>
                </button>

                <!-- DELIVERIES -->
                <a href="{{ route('rider.deliveries.index') }}"
                    class="hidden sm:inline-flex rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    Deliveries
                </a>

                <!-- USER DROPDOWN -->
                <div x-data="{ open: false }" class="relative">
                    
                    <!-- BUTTON -->
                    <button @click="open = !open"
                        class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-800">

                        @if (auth()->user()->avatar_path)
                            <img src="{{ asset('storage/'.auth()->user()->avatar_path) }}"
                                class="h-7 w-7 rounded-full object-cover ring-2 ring-white/20" />
                        @else
                            <div class="grid h-7 w-7 place-items-center rounded-full bg-white/10 text-xs font-black">
                                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif

                        <span class="hidden sm:inline">
                            {{ auth()->user()->name }}
                        </span>

                        <svg class="h-4 w-4 transition-transform"
                            :class="{ 'rotate-180': open }"
                            viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    <!-- DROPDOWN -->
                    <div x-cloak
                        x-show="open"
                        @click.outside="open = false"
                        x-transition
                        class="absolute right-0 mt-2 w-56 max-w-[calc(100vw-2rem)] origin-top-right rounded-2xl border border-gray-100 bg-white shadow-lg dark:border-gray-800 dark:bg-gray-900">

                        <div class="px-4 py-3">
                            <div class="truncate text-sm font-bold text-gray-900 dark:text-gray-100">
                                {{ auth()->user()->name }}
                            </div>
                            <div class="truncate text-xs text-gray-500 dark:text-gray-400">
                                {{ auth()->user()->email }}
                            </div>
                        </div>

                        <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

                        <div class="py-2 text-sm">
                            <a href="{{ route('market.profile.edit') }}"
                                class="block px-4 py-2 font-semibold hover:bg-gray-50 dark:hover:bg-gray-800">
                                Profile
                            </a>
                            <a href="{{ route('rider.dashboard') }}"
                                class="block px-4 py-2 font-semibold hover:bg-gray-50 dark:hover:bg-gray-800">
                                Dashboard
                            </a>
                            <a href="{{ route('rider.deliveries.index') }}"
                                class="block px-4 py-2 font-semibold hover:bg-gray-50 dark:hover:bg-gray-800">
                                Deliveries
                            </a>
                        </div>

                        <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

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