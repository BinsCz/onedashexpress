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
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-orange-500 to-red-500 text-white shadow-md group-hover:scale-110 transition-transform duration-200">
                        <span class="text-sm font-black">OD</span>
                    </div>
                    <div class="hidden sm:block">
                        <div class="text-sm font-bold leading-4 text-market-red dark:text-red-400">OneDash</div>
                        <div class="text-xs text-gray-500 leading-4 dark:text-gray-400">Local Marketplace</div>
                    </div>
                </a>

                <!-- SEARCH -->
                <form action="{{ route('products.index') }}" method="GET" class="mx-auto hidden w-full max-w-2xl sm:block">
                    <div class="flex items-center rounded-2xl border-2 border-orange-200 bg-white px-3 py-2 shadow-sm focus-within:ring-2 focus-within:ring-orange-400 focus-within:border-orange-400 dark:border-orange-900/30 dark:bg-gray-900 transition-all duration-200">
                        <input name="q" value="{{ request('q') }}" placeholder="Search for products..." 
                            class="w-full border-0 bg-transparent px-2 text-sm focus:outline-none text-gray-700 dark:text-gray-200 placeholder-gray-500" />
                        <button type="submit" class="rounded-xl bg-gradient-to-r from-orange-500 to-red-500 px-4 py-2 text-sm font-bold text-white hover:from-orange-600 hover:to-red-600 hover:shadow-lg transition-all duration-200">
                            Search
                        </button>
                    </div>
                </form>

                <div class="flex items-center gap-2">

                    @auth
                        <!-- MESSAGE DROPDOWN -->
                        <x-message-dropdown :delivery-chats="$deliveryChats" />

                        <!-- CART -->
                        <a href="{{ route('cart.index') }}"
                            class="rounded-xl px-3 py-2 text-sm font-semibold text-market-red hover:bg-orange-50 dark:text-red-400 dark:hover:bg-gray-800 transition-all duration-200">
                            🛒 Cart
                        </a>

                        <!-- ✅ DROPDOWN -->
                        <div x-data="{ open: false }" class="relative">

                            <!-- BUTTON -->
                            <button type="button"
                                @click="open = !open"
                                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-red-500 px-3 py-2 text-sm font-semibold text-white hover:from-orange-600 hover:to-red-600 hover:shadow-lg hover:scale-105 transition-all duration-200">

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
                                    <a href="{{ route('market.profile.edit') }}" class="block px-4 py-2 font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">Profile</a>
                                    <a href="{{ route('orders.index') }}" class="block px-4 py-2 font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">My Orders</a>
                                    <a href="{{ route('wishlist.index') }}" class="block px-4 py-2 font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">Wishlist</a>
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">Dashboard</a>
                                </div>

                                <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

                                <!-- LOGOUT -->
                                <form method="POST" action="{{ route('logout') }}" class="p-2">
                                    @csrf
                                    <button type="submit"
                                        class="w-full rounded-xl bg-market-red px-4 py-2 text-left text-sm font-bold text-white hover:bg-red-700 hover:shadow-md transition-all">
                                        Log out
                                    </button>
                                </form>
                            </div>
                        </div>

                    @else
                        <a href="{{ route('login') }}"
                            class="rounded-xl px-4 py-2 text-sm font-semibold text-market-red hover:bg-orange-50 dark:text-red-400 dark:hover:bg-gray-800 transition-all duration-200">
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                            class="rounded-xl bg-gradient-to-r from-orange-500 to-red-500 px-4 py-2 text-sm font-bold text-white hover:from-orange-600 hover:to-red-600 hover:shadow-lg hover:scale-105 transition-all duration-200">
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

    <footer class="mt-20 border-t-2 border-orange-200 bg-gradient-to-br from-white via-orange-50 to-red-50 dark:border-gray-800 dark:from-gray-900 dark:via-gray-900 dark:to-gray-950">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            
            <!-- GRID -->
            <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-4">
                
                <!-- BRAND -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center shadow-lg">
                            <span class="text-white font-black text-lg">OD</span>
                        </div>
                        <div>
                            <div class="text-lg font-black text-market-red dark:text-red-400">
                                OneDash Express
                            </div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">Local Marketplace</div>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                        Fast, reliable, and local delivery service designed to connect businesses 
                        and customers efficiently in your area.
                    </p>
                    <div class="mt-4 flex gap-3">
                        <a href="#" class="h-10 w-10 rounded-xl bg-orange-100 dark:bg-gray-800 flex items-center justify-center text-market-orange hover:bg-gradient-to-br hover:from-orange-500 hover:to-red-500 hover:text-white hover:scale-110 transition-all duration-200">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="h-10 w-10 rounded-xl bg-orange-100 dark:bg-gray-800 flex items-center justify-center text-market-orange hover:bg-gradient-to-br hover:from-orange-500 hover:to-red-500 hover:text-white hover:scale-110 transition-all duration-200">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                        <a href="#" class="h-10 w-10 rounded-xl bg-orange-100 dark:bg-gray-800 flex items-center justify-center text-market-orange hover:bg-gradient-to-br hover:from-orange-500 hover:to-red-500 hover:text-white hover:scale-110 transition-all duration-200">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- NAVIGATION -->
                <div>
                    <div class="text-sm font-black text-market-red dark:text-red-400 mb-4">
                        Quick Links
                    </div>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange hover:translate-x-1 inline-block transition-all duration-200 font-semibold">🏠 Home</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange hover:translate-x-1 inline-block transition-all duration-200 font-semibold">🛍️ Shop</a></li>
                        <li><a href="{{ route('orders.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange hover:translate-x-1 inline-block transition-all duration-200 font-semibold">📦 Orders</a></li>
                        <li><a href="{{ route('market.profile.edit') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange hover:translate-x-1 inline-block transition-all duration-200 font-semibold">👤 Profile</a></li>
                    </ul>
                </div>

                <!-- SUPPORT -->
                <div>
                    <div class="text-sm font-black text-market-red dark:text-red-400 mb-4">
                        Support
                    </div>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange hover:translate-x-1 inline-block transition-all duration-200 font-semibold">❓ Help Center</a></li>
                        <li><a href="#" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange hover:translate-x-1 inline-block transition-all duration-200 font-semibold">📧 Contact Us</a></li>
                        <li><a href="#" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange hover:translate-x-1 inline-block transition-all duration-200 font-semibold">↩️ Return Policy</a></li>
                        <li><a href="#" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange hover:translate-x-1 inline-block transition-all duration-200 font-semibold">🚚 Shipping Info</a></li>
                    </ul>
                </div>

                <!-- CONTACT -->
                <div>
                    <div class="text-sm font-black text-market-red dark:text-red-400 mb-4">
                        Contact
                    </div>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2">
                            <span class="text-market-orange">📞</span>
                            <span class="text-sm text-gray-600 dark:text-gray-400 font-semibold">+63 912 345 6789</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-market-orange">📧</span>
                            <a href="mailto:support@onedash.com" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange transition-colors font-semibold">support@onedash.com</a>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-market-orange">📍</span>
                            <span class="text-sm text-gray-600 dark:text-gray-400 font-semibold">Hinoba-an, Philippines</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-market-orange">🕐</span>
                            <span class="text-sm text-gray-600 dark:text-gray-400 font-semibold">24/7 Support</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- DIVIDER -->
            <div class="my-10 border-t-2 border-orange-200 dark:border-gray-800"></div>

            <!-- BOTTOM -->
            <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
                <div class="text-sm text-gray-600 dark:text-gray-400 font-semibold">
                    © {{ date('Y') }} <span class="text-market-red dark:text-red-400 font-black">OneDash Express</span>. All rights reserved.
                </div>

                <div class="flex flex-wrap justify-center gap-6">
                    <a href="#" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange transition-colors font-semibold">Privacy Policy</a>
                    <span class="text-gray-300 dark:text-gray-700">•</span>
                    <a href="#" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange transition-colors font-semibold">Terms of Service</a>
                    <span class="text-gray-300 dark:text-gray-700">•</span>
                    <a href="#" class="text-sm text-gray-600 dark:text-gray-400 hover:text-market-orange transition-colors font-semibold">Cookies</a>
                </div>
            </div>

            <!-- MADE WITH LOVE -->
            <div class="mt-8 text-center">
                <p class="text-xs text-gray-500 dark:text-gray-500">
                    Made with <span class="text-red-500 animate-pulse">❤️</span> using <span class="font-bold text-market-orange">Laravel Framework</span>
                </p>
            </div>
        </div>
    </footer>

    @stack('scripts')

    </body>
    </html>