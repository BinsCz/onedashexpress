    <!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'OneDash Express') }}</title>

        @include('partials.vite')

        <!-- ✅ Alpine.js (REQUIRED) -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- ✅ Fix x-cloak flicker -->
        <style>
            [x-cloak] { display: none !important; }
        </style>

        @stack('head')
    </head>

    <body class="min-h-screen bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">

    <header class="sticky top-0 z-40 border-b border-gray-100 bg-white/90 backdrop-blur dark:border-gray-800 dark:bg-gray-950/90">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center gap-3">

                <!-- LOGO -->
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="grid h-9 w-9 place-items-center rounded-xl bg-market-orange text-white shadow-sm">
                        <span class="text-sm font-black">OD</span>
                    </div>
                    <div class="hidden sm:block">
                        <div class="text-sm font-semibold leading-4">OneDash</div>
                        <div class="text-xs text-gray-500 leading-4 dark:text-gray-400">Local Marketplace</div>
                    </div>
                </a>

                <!-- SEARCH -->
                <form action="{{ route('products.index') }}" method="GET" class="mx-auto hidden w-full max-w-2xl sm:block">
                    <div class="flex items-center rounded-2xl border border-gray-200 bg-white px-3 py-2 shadow-sm focus-within:ring-2 focus-within:ring-market-orange/30 dark:border-gray-800 dark:bg-gray-900">
                        <input name="q" value="{{ request('q') }}" placeholder="Search for products..." 
                            class="w-full border-0 bg-transparent px-2 text-sm focus:outline-none" />
                        <button type="submit" class="rounded-xl bg-market-orange px-4 py-2 text-sm font-semibold text-white hover:bg-market-orange/90">
                            Search
                        </button>
                    </div>
                </form>

                <div class="flex items-center gap-2">

                    <!-- THEME BUTTON -->
                    <button type="button" @click="$store?.theme?.toggle && $store.theme.toggle()"
                        class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white p-2 text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                        🌙
                    </button>

                    @auth
                        <!-- MESSAGE DROPDOWN -->
                        <x-message-dropdown :delivery-chats="$deliveryChats" />

                        <!-- CART -->
                        <a href="{{ route('cart.index') }}"
                            class="rounded-xl px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">
                            Cart
                        </a>

                        <!-- ✅ DROPDOWN -->
                        <div x-data="{ open: false }" class="relative">

                            <!-- BUTTON -->
                            <button type="button"
                                @click="open = !open"
                                class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-800">

                                @if (auth()->user()->avatar_path)
                                    <img src="{{ asset('storage/'.auth()->user()->avatar_path) }}"
                                        class="h-7 w-7 rounded-full object-cover" alt="Avatar">
                                @else
                                    <div class="grid h-7 w-7 place-items-center rounded-full bg-white/10 text-xs font-black">
                                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                @endif

                                <span class="hidden sm:inline">My Account</span>

                                <svg class="h-4 w-4 transition-transform"
                                    :class="{ 'rotate-180': open }"
                                    viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.24 4.5a.75.75 0 01-1.08 0l-4.24-4.5a.75.75 0 01.02-1.06z"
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
                                class="absolute right-0 mt-2 w-56 origin-top-right rounded-2xl border border-gray-100 bg-white shadow-lg dark:border-gray-800 dark:bg-gray-900">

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
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100">Profile</a>
                                    <a href="{{ route('orders.index') }}" class="block px-4 py-2 hover:bg-gray-100">My Orders</a>
                                    <a href="{{ route('wishlist.index') }}" class="block px-4 py-2 hover:bg-gray-100">Wishlist</a>
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">Dashboard</a>
                                </div>

                                <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

                                <!-- LOGOUT -->
                                <form method="POST" action="{{ route('logout') }}" class="p-2">
                                    @csrf
                                    <button type="submit"
                                        class="w-full rounded-xl px-4 py-2 text-left text-sm font-bold hover:bg-gray-100">
                                        Log out
                                    </button>
                                </form>
                            </div>
                        </div>

                    @else
                        <a href="{{ route('login') }}"
                            class="rounded-xl px-3 py-2 text-sm font-semibold hover:bg-gray-100">
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                            class="rounded-xl bg-market-orange px-3 py-2 text-sm font-semibold text-white">
                            Sign up
                        </a>
                    @endauth

                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <x-flash-messages />
        {{ $slot }}
    </main>

    <footer class="border-t border-gray-100 bg-white dark:border-gray-800 dark:bg-gray-950">
        <div class="mx-auto max-w-7xl px-4 py-12 text-sm text-gray-500 dark:text-gray-400">
            
            <!-- GRID -->
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
                
                <!-- BRAND -->
                <div>
                    <div class="text-lg font-extrabold text-gray-800 dark:text-gray-100">
                        OneDash Express
                    </div>
                    <p class="mt-3 text-sm leading-relaxed">
                        Fast, reliable, and local delivery service designed to connect businesses 
                        and customers efficiently in your area.
                    </p>
                </div>

                <!-- NAVIGATION -->
                <div>
                    <div class="text-sm font-bold text-gray-700 dark:text-gray-200">
                        Quick Links
                    </div>
                    <ul class="mt-3 space-y-2">
                        <li><a href="{{ route('home') }}" class="hover:text-market-orange transition">Home</a></li>
                        <li><a href="#" class="hover:text-market-orange transition">Shop</a></li>
                        <li><a href="#" class="hover:text-market-orange transition">Orders</a></li>
                        <li><a href="#" class="hover:text-market-orange transition">Profile</a></li>
                    </ul>
                </div>

                <!-- SUPPORT -->
                <div>
                    <div class="text-sm font-bold text-gray-700 dark:text-gray-200">
                        Support
                    </div>
                    <ul class="mt-3 space-y-2">
                        <li><a href="#" class="hover:text-market-orange transition">Help Center</a></li>
                        <li><a href="#" class="hover:text-market-orange transition">Contact Us</a></li>
                        <li><a href="#" class="hover:text-market-orange transition">Return Policy</a></li>
                        <li><a href="#" class="hover:text-market-orange transition">Shipping Info</a></li>
                    </ul>
                </div>

                <!-- CONTACT -->
                <div>
                    <div class="text-sm font-bold text-gray-700 dark:text-gray-200">
                        Contact
                    </div>
                    <ul class="mt-3 space-y-2">
                        <li>📞 +63 912 345 6789</li>
                        <li>📧 support@onedash.com</li>
                        <li>📍 Hinoba-an, Philippines</li>
                    </ul>
                </div>
            </div>

            <!-- DIVIDER -->
            <div class="my-8 border-t border-gray-100 dark:border-gray-800"></div>

            <!-- BOTTOM -->
            <div class="flex flex-col items-center justify-between gap-4 text-xs md:flex-row">
                <div>
                    © {{ date('Y') }} OneDash Express. All rights reserved.
                </div>

                <div class="flex gap-6">
                    <a href="#" class="hover:text-market-orange transition">Privacy Policy</a>
                    <a href="#" class="hover:text-market-orange transition">Terms of Service</a>
                    <a href="#" class="hover:text-market-orange transition">Cookies</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')

    </body>
    </html>