<!-- Mobile overlay -->
<div x-show="sidebarOpen" x-transition class="fixed inset-0 z-50 lg:hidden" style="display: none;">
    <div class="absolute inset-0 bg-gray-900/40" @click="sidebarOpen = false"></div>

    <aside class="absolute inset-y-0 left-0 w-72 border-r border-gray-200 bg-white shadow-xl dark:border-gray-800 dark:bg-gray-900">
        <div class="flex items-center justify-between px-4 py-4 border-b border-gray-100 dark:border-gray-800">
            <a href="{{ route('rider.dashboard') }}" class="inline-flex items-center gap-3">
                <div class="grid h-10 w-10 place-items-center rounded-2xl bg-market-orange text-white shadow-sm">
                    <span class="text-sm font-black">OD</span>
                </div>
                <div>
                    <div class="text-sm font-black text-gray-900 dark:text-gray-100">Rider</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">OneDash Express</div>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="rounded-xl p-2 text-gray-500 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        @include('layouts.rider.sidebar-links')
    </aside>
</div>

<!-- Desktop sidebar -->
<aside class="hidden lg:fixed lg:inset-y-0 lg:z-40 lg:flex lg:w-72 lg:flex-col bg-white border-r border-gray-100 dark:border-gray-800 dark:bg-gray-900">
    <div class="px-5 py-5">
        <a href="{{ route('rider.dashboard') }}" class="inline-flex items-center gap-3">
            <div class="grid h-10 w-10 place-items-center rounded-2xl bg-market-orange text-white shadow-sm">
                <span class="text-sm font-black">OD</span>
            </div>
            <div>
                <div class="text-sm font-black text-gray-900 dark:text-gray-100">Rider</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">OneDash Express</div>
            </div>
        </a>
    </div>

    @include('layouts.rider.sidebar-links')

    <div class="mt-auto space-y-2 p-4">
        <a href="{{ route('profile.edit') }}" class="flex items-center justify-between rounded-2xl border border-orange-200 bg-orange-50 px-4 py-3 text-sm font-bold text-market-red hover:bg-white hover:shadow-md hover:border-orange-300 dark:border-gray-800 dark:bg-gray-950 dark:text-red-400 dark:hover:bg-gray-900 transition-all duration-200">
            <span>Profile</span>
            <svg class="h-4 w-4 text-market-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10" />
            </svg>
        </a>
        <a href="{{ route('home') }}" class="flex items-center justify-between rounded-2xl border border-orange-200 bg-orange-50 px-4 py-3 text-sm font-bold text-market-red hover:bg-white hover:shadow-md hover:border-orange-300 dark:border-gray-800 dark:bg-gray-950 dark:text-red-400 dark:hover:bg-gray-900 transition-all duration-200">
            <span>View marketplace</span>
            <svg class="h-4 w-4 text-market-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10" />
            </svg>
        </a>
    </div>
</aside>
