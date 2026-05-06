<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: false }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'OneDash Express') }} - Local Marketplace</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gradient-to-br from-orange-50 via-red-50 to-white dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 min-h-screen">
    
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-lg border-b border-orange-100 dark:border-gray-800 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center gap-3 group cursor-pointer">
                    <div class="h-10 w-10 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-200">
                        <span class="text-white font-black text-lg">OD</span>
                    </div>
                    <div>
                        <div class="text-lg font-black text-market-red dark:text-red-400">OneDash Express</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">Local Marketplace</div>
                    </div>
                </div>

                <!-- Auth Links -->
                @if (Route::has('login'))
                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded-xl border-2 border-orange-200 text-market-red font-semibold hover:bg-orange-50 hover:border-orange-300 hover:shadow-md transition-all duration-200">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-gray-700 dark:text-gray-300 font-semibold hover:text-market-red hover:bg-orange-50 dark:hover:bg-gray-800 transition-all duration-200">
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-orange-500 to-red-500 text-white font-bold hover:from-orange-600 hover:to-red-600 hover:shadow-lg hover:scale-105 transition-all duration-200">
                                    Get Started
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-100 dark:bg-orange-900/30 border border-orange-200 dark:border-orange-800">
                        <span class="h-2 w-2 rounded-full bg-orange-500 animate-pulse"></span>
                        <span class="text-sm font-semibold text-market-red dark:text-red-400">Shopee-Inspired Local Marketplace</span>
                    </div>

                    <h1 class="text-5xl lg:text-6xl font-black text-market-red dark:text-red-400 leading-tight">
                        Your Local
                        <span class="block text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-red-500">
                            Marketplace
                        </span>
                    </h1>

                    <p class="text-xl text-gray-600 dark:text-gray-300 leading-relaxed">
                        Connect with local shops, discover amazing products, and enjoy fast delivery right to your doorstep. Built with Laravel 12, Blade, and Tailwind CSS.
                    </p>

                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('home') }}" class="group px-8 py-4 rounded-2xl bg-gradient-to-r from-orange-500 to-red-500 text-white font-bold text-lg hover:from-orange-600 hover:to-red-600 hover:shadow-2xl hover:scale-105 transition-all duration-200 flex items-center gap-2">
                            <span>Explore Marketplace</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                        <a href="{{ route('register') }}" class="px-8 py-4 rounded-2xl border-2 border-orange-300 text-market-red font-bold text-lg hover:bg-orange-50 hover:border-orange-400 hover:shadow-lg transition-all duration-200">
                            Join Now
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 pt-8">
                        <div class="text-center">
                            <div class="text-3xl font-black text-market-red dark:text-red-400">4</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400 font-semibold">User Roles</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-black text-market-red dark:text-red-400">100%</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400 font-semibold">Local</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-black text-market-red dark:text-red-400">Fast</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400 font-semibold">Delivery</div>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Feature Cards -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 p-6 rounded-2xl bg-white dark:bg-gray-800 border-2 border-orange-200 dark:border-orange-900/30 hover:shadow-xl hover:scale-105 transition-all duration-200">
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-market-red dark:text-red-400">Shop Locally</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Support local businesses</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 rounded-2xl bg-white dark:bg-gray-800 border-2 border-orange-200 dark:border-orange-900/30 hover:shadow-xl hover:scale-105 transition-all duration-200">
                        <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-market-red dark:text-red-400 mb-1">Flash Sales</h3>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Limited time offers</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-white dark:bg-gray-800 border-2 border-orange-200 dark:border-orange-900/30 hover:shadow-xl hover:scale-105 transition-all duration-200">
                        <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-market-red dark:text-red-400 mb-1">Fast Delivery</h3>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Quick & reliable</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="py-20 px-4 sm:px-6 lg:px-8 bg-white/50 dark:bg-gray-900/50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black text-market-red dark:text-red-400 mb-4">Four Powerful Roles</h2>
                <p class="text-xl text-gray-600 dark:text-gray-300">Complete marketplace ecosystem for everyone</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Admin -->
                <div class="group p-8 rounded-2xl bg-white dark:bg-gray-800 border-2 border-orange-200 dark:border-orange-900/30 hover:border-orange-400 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-market-red dark:text-red-400 mb-3">Admin</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Manage users, shops, products, and marketplace operations</p>
                </div>

                <!-- Seller -->
                <div class="group p-8 rounded-2xl bg-white dark:bg-gray-800 border-2 border-orange-200 dark:border-orange-900/30 hover:border-orange-400 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-market-red dark:text-red-400 mb-3">Seller</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">List products, manage inventory, and process orders</p>
                </div>

                <!-- Customer -->
                <div class="group p-8 rounded-2xl bg-white dark:bg-gray-800 border-2 border-orange-200 dark:border-orange-900/30 hover:border-orange-400 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-market-red dark:text-red-400 mb-3">Customer</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Browse, shop, and track orders from local stores</p>
                </div>

                <!-- Rider -->
                <div class="group p-8 rounded-2xl bg-white dark:bg-gray-800 border-2 border-orange-200 dark:border-orange-900/30 hover:border-orange-400 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-market-red dark:text-red-400 mb-3">Rider</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Accept deliveries and earn with flexible schedules</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tech Stack -->
    <div class="py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto text-center">
            <h2 class="text-4xl font-black text-market-red dark:text-red-400 mb-4">Built with Modern Tech</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-12">Powered by Laravel ecosystem</p>
            
            <div class="flex flex-wrap justify-center gap-8">
                <div class="px-6 py-3 rounded-xl bg-white dark:bg-gray-800 border-2 border-orange-200 dark:border-orange-900/30 font-bold text-market-red dark:text-red-400">
                    Laravel 12
                </div>
                <div class="px-6 py-3 rounded-xl bg-white dark:bg-gray-800 border-2 border-orange-200 dark:border-orange-900/30 font-bold text-market-red dark:text-red-400">
                    Blade Templates
                </div>
                <div class="px-6 py-3 rounded-xl bg-white dark:bg-gray-800 border-2 border-orange-200 dark:border-orange-900/30 font-bold text-market-red dark:text-red-400">
                    Tailwind CSS
                </div>
                <div class="px-6 py-3 rounded-xl bg-white dark:bg-gray-800 border-2 border-orange-200 dark:border-orange-900/30 font-bold text-market-red dark:text-red-400">
                    Sanctum Auth
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-orange-500 to-red-500">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl lg:text-5xl font-black text-white mb-6">Ready to Get Started?</h2>
            <p class="text-xl text-white/90 mb-8">Join our local marketplace community today</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}" class="px-8 py-4 rounded-2xl bg-white text-market-red font-bold text-lg hover:bg-gray-100 hover:shadow-2xl hover:scale-105 transition-all duration-200">
                    Create Account
                </a>
                <a href="{{ route('home') }}" class="px-8 py-4 rounded-2xl border-2 border-white text-white font-bold text-lg hover:bg-white/10 hover:shadow-2xl transition-all duration-200">
                    Browse Products
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-12 px-4 sm:px-6 lg:px-8 bg-white dark:bg-gray-900 border-t border-orange-100 dark:border-gray-800">
        <div class="max-w-7xl mx-auto text-center">
            <div class="flex items-center justify-center gap-3 mb-4">
                <div class="h-10 w-10 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center">
                    <span class="text-white font-black text-lg">OD</span>
                </div>
                <span class="text-xl font-black text-market-red dark:text-red-400">OneDash Express</span>
            </div>
            <p class="text-gray-600 dark:text-gray-400 mb-4">Your trusted local marketplace</p>
            <p class="text-sm text-gray-500 dark:text-gray-500">
                Built with ❤️ using Laravel Framework
            </p>
        </div>
    </footer>

</body>
</html>
