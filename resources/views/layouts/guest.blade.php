<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @include('partials.vite')
    </head>
    <body class="font-sans text-gray-900 antialiased dark:bg-gray-950 dark:text-gray-100">
        <div class="min-h-screen bg-gradient-to-b from-orange-50 via-white to-gray-50 dark:from-gray-950 dark:via-gray-950 dark:to-gray-900">
            <div class="mx-auto grid min-h-screen max-w-7xl grid-cols-1 items-stretch gap-0 px-4 py-10 sm:px-6 lg:grid-cols-2 lg:gap-10 lg:px-8">
                <aside class="hidden lg:flex lg:flex-col lg:justify-between">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <div class="grid h-11 w-11 place-items-center rounded-2xl bg-market-orange text-white shadow-sm">
                            <span class="text-sm font-black">OD</span>
                        </div>
                        <div>
                            <div class="text-base font-black">OneDash Express</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">Local marketplace management</div>
                        </div>
                    </a>

                    <div class="mt-12 max-w-md">
                        <h1 class="text-4xl font-black leading-tight text-gray-900 dark:text-gray-100">
                            A modern marketplace<br />for local shops.
                        </h1>
                        <p class="mt-4 text-base text-gray-600 dark:text-gray-400">
                            Clean checkout, fast browsing, and role-based dashboards for Admin, Seller, Customer, and Rider.
                        </p>

                        <div class="mt-8 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-3xl border border-gray-100 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                                <div class="text-xs font-semibold text-gray-500">Marketplace UI</div>
                                <div class="mt-2 text-lg font-black text-market-orange">Shopee-inspired</div>
                            </div>
                            <div class="rounded-3xl border border-gray-100 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                                <div class="text-xs font-semibold text-gray-500">Secure Auth</div>
                                <div class="mt-2 text-lg font-black text-gray-900 dark:text-gray-100">Laravel Breeze</div>
                            </div>
                        </div>
                    </div>

                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        <span class="font-semibold text-gray-700 dark:text-gray-200">Tip:</span> Use your role dashboard after login.
                    </div>
                </aside>

                <main class="flex flex-col justify-center">
                    <div class="mx-auto w-full max-w-md">
                        <div class="lg:hidden mb-6">
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                                <div class="grid h-11 w-11 place-items-center rounded-2xl bg-market-orange text-white shadow-sm">
                                    <span class="text-sm font-black">OD</span>
                                </div>
                                <div>
                                    <div class="text-base font-black">OneDash Express</div>
                                    <div class="text-sm text-gray-600">Local marketplace</div>
                                </div>
                            </a>
                        </div>

                        <div class="rounded-3xl border border-gray-100 bg-white px-6 py-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 sm:px-8">
                            {{ $slot }}
                        </div>

                        <div class="mt-6 text-center text-xs text-gray-500 dark:text-gray-400">
                            By continuing, you agree to our marketplace terms and policies.
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
