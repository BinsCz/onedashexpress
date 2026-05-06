<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-100 border border-orange-200 mb-3">
            <span class="h-2 w-2 rounded-full bg-orange-500 animate-pulse"></span>
            <span class="text-xs font-bold text-market-red">Welcome back</span>
        </div>
        <h1 class="mt-1 text-3xl font-black tracking-tight text-market-red">Sign in to your account</h1>
        <p class="mt-2 text-sm text-gray-600 font-medium">
            Access your orders, shop tools, and dashboards.
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-market-red font-bold" />
            <x-text-input id="email" class="block mt-1 w-full border-2 border-orange-200 focus:border-orange-400 focus:ring-orange-400" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-market-red font-bold" />

            <x-text-input id="password" class="block mt-1 w-full border-2 border-orange-200 focus:border-orange-400 focus:ring-orange-400"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox" class="rounded border-2 border-orange-300 text-market-orange shadow-sm focus:ring-orange-400 focus:ring-2" name="remember">
                <span class="ms-2 text-sm text-gray-700 font-semibold group-hover:text-market-red transition-colors">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="mt-6 space-y-4">
            @if (Route::has('password.request'))
                <a class="inline-flex items-center gap-1 text-sm font-bold text-market-orange hover:text-market-red transition-colors" href="{{ route('password.request') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <div class="flex gap-3">
                <a href="{{ route('home') }}" class="flex-1 inline-flex items-center justify-center rounded-2xl border-2 border-orange-200 bg-white px-4 py-3 text-sm font-black text-market-red hover:bg-orange-50 hover:border-orange-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2 transition-all duration-200">
                    {{ __('Cancel') }}
                </a>
                <x-primary-button class="flex-1 rounded-2xl py-3 text-sm font-black normal-case tracking-normal shadow-lg hover:shadow-xl">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>

            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500">Or continue with</span>
                </div>
            </div>

            <a href="{{ route('social.redirect', 'facebook') }}" class="w-full flex items-center justify-center gap-3 px-4 py-3 border border-gray-300 rounded-2xl shadow-sm bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5" fill="#1877F2" viewBox="0 0 24 24">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
                <span class="text-sm font-semibold text-gray-700">Continue with Facebook</span>
            </a>

            <div class="text-center text-sm text-gray-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-bold text-market-orange hover:underline">Create one</a>
            </div>
        </div>
    </form>
</x-guest-layout>
