<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <div class="text-xs font-semibold text-gray-500">Welcome back</div>
        <h1 class="mt-1 text-2xl font-black tracking-tight text-gray-900">Sign in to your account</h1>
        <p class="mt-2 text-sm text-gray-600">
            Access your orders, shop tools, and dashboards.
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-market-orange shadow-sm focus:ring-market-orange/30" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="mt-6 space-y-4">
            @if (Route::has('password.request'))
                <a class="inline-flex text-sm font-semibold text-gray-700 hover:text-market-orange" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="w-full rounded-2xl py-3 text-sm font-black normal-case tracking-normal">
                {{ __('Log in') }}
            </x-primary-button>

            <div class="text-center text-sm text-gray-600">
                Don’t have an account?
                <a href="{{ route('register') }}" class="font-bold text-market-orange hover:underline">Create one</a>
            </div>
        </div>
    </form>
</x-guest-layout>
