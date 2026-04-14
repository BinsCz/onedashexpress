<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'OneDash Express') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @include('partials.vite', ['entrypoints' => ['resources/css/app.css', 'resources/js/app.js', 'resources/js/echo.js']])

        @stack('head')
    </head>
    <body class="font-sans antialiased">
        @php
            $user = auth()->user();
            $isAdminArea = $user && $user->isAdmin() && request()->routeIs('admin.*');
            $isRiderArea = $user && $user->isRider() && request()->routeIs('rider.*');
            $isSellerArea = $user && $user->isSeller() && request()->routeIs('seller.*');
        @endphp

        @if ($isAdminArea)
            <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
                @include('layouts.admin.sidebar')

                <div class="lg:pl-72">
                    @include('layouts.admin.topbar')

                    <!-- Page Heading -->
                    @isset($header)
                        <header class="border-b border-gray-100 bg-white dark:border-gray-800 dark:bg-gray-900">
                            <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <!-- Page Content -->
                    <main class="py-6">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        @elseif ($isRiderArea)
            <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
                @include('layouts.rider.sidebar')

                <div class="lg:pl-72">
                    @include('layouts.rider.topbar')

                    <!-- Page Heading -->
                    @isset($header)
                        <header class="border-b border-gray-100 bg-white dark:border-gray-800 dark:bg-gray-900">
                            <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <!-- Page Content -->
                    <main class="py-6">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        @elseif ($isSellerArea)
            <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
                @include('layouts.seller.sidebar')

                <div class="lg:pl-72">
                    @include('layouts.seller.topbar')

                    <!-- Page Heading -->
                    @isset($header)
                        <header class="border-b border-gray-100 bg-white dark:border-gray-800 dark:bg-gray-900">
                            <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <!-- Page Content -->
                    <main class="py-6">
                        {{ $slot }}
                    </main>
                </div>
            </div>
        @else
            <div class="min-h-screen bg-gray-100 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="border-b border-gray-100 bg-white shadow dark:border-gray-800 dark:bg-gray-900 dark:shadow-none">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main>
                    {{ $slot }}
                </main>
            </div>
        @endif

        @stack('scripts')
    </body>
</html>
