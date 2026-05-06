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
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen bg-gradient-to-br from-orange-500 via-red-500 to-orange-600">
            <div class="mx-auto grid min-h-screen max-w-7xl grid-cols-1 items-stretch gap-0 px-4 py-10 sm:px-6 lg:grid-cols-2 lg:gap-10 lg:px-8">
                <aside class="hidden lg:flex lg:flex-col lg:justify-between">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-market-red shadow-xl group-hover:scale-110 transition-transform duration-200">
                            <span class="text-base font-black">OD</span>
                        </div>
                        <div>
                            <div class="text-lg font-black text-white">OneDash Express</div>
                            <div class="text-sm text-orange-100 font-semibold">Local marketplace management</div>
                        </div>
                    </a>

                    <div class="mt-12 max-w-md">
                        <h1 class="text-5xl font-black leading-tight text-white drop-shadow-lg">
                            A modern marketplace<br />for local shops.
                        </h1>
                        

                        <div class="mt-8 grid gap-4">
                            <div class="rounded-3xl border-2 border-white/30 bg-white/15 backdrop-blur-sm p-6 shadow-xl hover:bg-white/25 hover:scale-105 transition-all duration-200">
                                <div class="text-xs font-bold text-orange-100">🛍️ Marketplace UI</div>
                                <div class="mt-2 text-xl font-black text-white">Shopee-inspired Design</div>
                            </div>
                        </div>
                    </div>

                    <div class="text-sm text-orange-50 font-semibold">
                        <span class="font-black text-white">💡 Tip:</span> Use your role dashboard after login.
                    </div>
                </aside>

                <main class="flex flex-col justify-center">
                    <div class="mx-auto w-full max-w-md">
                        <div class="lg:hidden mb-6">
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                                <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-market-red shadow-xl group-hover:scale-110 transition-transform duration-200">
                                    <span class="text-base font-black">OD</span>
                                </div>
                                <div>
                                    <div class="text-lg font-black text-white">OneDash Express</div>
                                    <div class="text-sm text-orange-100 font-semibold">Local marketplace</div>
                                </div>
                            </a>
                        </div>

                        <div class="rounded-3xl border-2 border-orange-300 bg-white px-6 py-6 shadow-2xl sm:px-8 hover:shadow-3xl transition-shadow duration-200">
                            {{ $slot }}
                        </div>

                        <div class="mt-6 text-center text-xs text-orange-50 font-semibold">
                            By continuing, you agree to our marketplace terms and policies.
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
