<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'OneDash Express') }}</title>

        @include('partials.vite')

        @stack('head')
    </head>
    <body class="min-h-screen bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
        <header class="sticky top-0 z-40 border-b border-gray-100 bg-white/90 backdrop-blur dark:border-gray-800 dark:bg-gray-950/90">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <div class="grid h-9 w-9 place-items-center rounded-xl bg-market-orange text-white shadow-sm">
                            <span class="text-sm font-black">OD</span>
                        </div>
                        <div class="hidden sm:block">
                            <div class="text-sm font-semibold leading-4">OneDash</div>
                            <div class="text-xs text-gray-500 leading-4 dark:text-gray-400">Local Marketplace</div>
                        </div>
                    </a>

                    <form action="{{ route('products.index') }}" method="GET" class="mx-auto hidden w-full max-w-2xl sm:block">
                        <div class="flex items-center rounded-2xl border border-gray-200 bg-white px-3 py-2 shadow-sm focus-within:ring-2 focus-within:ring-market-orange/30 dark:border-gray-800 dark:bg-gray-900">
                            <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/>
                            </svg>
                            <input name="q" value="{{ request('q') }}" placeholder="Search for products, shops, categories..." class="w-full border-0 bg-transparent px-2 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-0 dark:text-gray-100 dark:placeholder:text-gray-500" />
                            <button class="rounded-xl bg-market-orange px-4 py-2 text-sm font-semibold text-white hover:bg-market-orange/90">Search</button>
                        </div>
                    </form>

                    <div class="flex items-center gap-2">
                        <button type="button" @click="$store.theme.toggle()" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white p-2 text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800" aria-label="Toggle theme">
                            <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2M12 19v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M3 12h2M19 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                                <circle cx="12" cy="12" r="4" />
                            </svg>
                            <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
                            </svg>
                        </button>
                        @auth
                            <a href="{{ route('cart.index') }}" class="relative rounded-xl px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">
                                Cart
                            </a>

                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" @click.outside="open = false" class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                                    @if (auth()->user()->avatar_path)
                                        <img src="{{ asset('storage/'.auth()->user()->avatar_path) }}" class="h-7 w-7 rounded-full object-cover ring-2 ring-white/20" alt="Avatar" />
                                    @else
                                        <div class="grid h-7 w-7 place-items-center rounded-full bg-white/10 text-xs font-black">
                                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <span class="hidden sm:inline">My Account</span>
                                    <svg class="h-4 w-4 opacity-80 transition-transform" :class="{'rotate-180': open}" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </button>

                                <div x-cloak
                                    x-show="open"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-75"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    class="absolute right-0 z-50 mt-2 w-56 max-w-[calc(100vw-2rem)] origin-top-right overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-lg ring-1 ring-black/5 dark:border-gray-800 dark:bg-gray-900">
                                    <div class="px-4 py-3">
                                        <div class="truncate text-sm font-bold text-gray-900 dark:text-gray-100">{{ auth()->user()->name }}</div>
                                        <div class="truncate text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</div>
                                    </div>
                                    <div class="h-px bg-gray-100 dark:bg-gray-800"></div>
                                    <div class="py-2 text-sm">
                                        <a href="{{ route('market.profile.edit') }}" class="block px-4 py-2 font-semibold text-gray-700 hover:bg-gray-50 hover:text-market-orange dark:text-gray-200 dark:hover:bg-gray-800">Profile</a>
                                        <a href="{{ route('orders.index') }}" class="block px-4 py-2 font-semibold text-gray-700 hover:bg-gray-50 hover:text-market-orange dark:text-gray-200 dark:hover:bg-gray-800">My Orders</a>
                                        <a href="{{ route('wishlist.index') }}" class="block px-4 py-2 font-semibold text-gray-700 hover:bg-gray-50 hover:text-market-orange dark:text-gray-200 dark:hover:bg-gray-800">Wishlist</a>
                                        <a href="{{ route('dashboard') }}" class="block px-4 py-2 font-semibold text-gray-700 hover:bg-gray-50 hover:text-market-orange dark:text-gray-200 dark:hover:bg-gray-800">Dashboard</a>
                                    </div>
                                    <div class="h-px bg-gray-100 dark:bg-gray-800"></div>
                                    <form method="POST" action="{{ route('logout') }}" class="p-2">
                                        @csrf
                                        <button type="submit" class="w-full rounded-xl bg-gray-900 px-4 py-2 text-left text-sm font-bold text-white hover:bg-gray-800">
                                            Log out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Login</a>
                            <a href="{{ route('register') }}" class="rounded-xl bg-market-orange px-3 py-2 text-sm font-semibold text-white hover:bg-market-orange/90">Sign up</a>
                        @endauth
                    </div>
                </div>

                <div class="block pb-3 sm:hidden">
                    <form action="{{ route('products.index') }}" method="GET">
                        <div class="flex items-center rounded-2xl border border-gray-200 bg-white px-3 py-2 shadow-sm focus-within:ring-2 focus-within:ring-market-orange/30 dark:border-gray-800 dark:bg-gray-900">
                            <input name="q" value="{{ request('q') }}" placeholder="Search products..." class="w-full border-0 bg-transparent text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-0 dark:text-gray-100 dark:placeholder:text-gray-500" />
                            <button class="rounded-xl bg-market-orange px-3 py-2 text-sm font-semibold text-white">Go</button>
                        </div>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <x-flash-messages />
            {{ $slot }}
        </main>

        <footer class="border-t border-gray-100 bg-white dark:border-gray-800 dark:bg-gray-950">
            <div class="mx-auto max-w-7xl px-4 py-10 text-sm text-gray-500 dark:text-gray-400 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div class="font-semibold text-gray-700 dark:text-gray-200">OneDash Express</div>
                    <div>Built with Laravel {{ app()->version() }} · Orange marketplace UI</div>
                </div>
            </div>
        </footer>
        @stack('scripts')
    </body>
</html>
