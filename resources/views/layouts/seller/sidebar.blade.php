<!-- Mobile overlay -->
<div
    x-show="sidebarOpen"
    x-transition.opacity
    class="fixed inset-0 z-50 lg:hidden"
    style="display: none;"
>
    <!-- backdrop -->
    <div
        class="absolute inset-0 bg-black/50 backdrop-blur-sm"
        @click="sidebarOpen = false"
    ></div>

    <!-- sidebar -->
    <aside class="absolute inset-y-0 left-0 w-72 bg-white shadow-2xl border-r border-gray-100 dark:border-gray-800 dark:bg-gray-900 flex flex-col">

        <!-- header -->
        <div class="flex items-center justify-between px-5 py-5 border-b border-gray-100 dark:border-gray-800">
            <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3">
                <div class="grid h-10 w-10 place-items-center rounded-2xl bg-market-orange text-white shadow-md">
                    <span class="text-sm font-black">OD</span>
                </div>
                <div class="leading-tight">
                    <div class="text-sm font-black text-gray-900 dark:text-gray-100">Seller Panel</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">OneDash Express</div>
                </div>
            </a>

            <button
                @click="sidebarOpen = false"
                class="rounded-xl p-2 text-gray-500 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- navigation -->
        <div class="flex-1 overflow-y-auto py-2">
            @include('layouts.seller.sidebar-links')
        </div>

        <!-- bottom actions -->
        <div class="border-t border-gray-100 dark:border-gray-800 p-4 space-y-3">

            <a
                href="{{ route('seller.products.create') }}"
                class="flex items-center justify-between rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white hover:bg-market-orange/90 transition"
            >
                <span>Add product</span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="flex w-full items-center justify-between rounded-2xl bg-gray-900 px-4 py-3 text-sm font-bold text-white hover:bg-gray-800 transition"
                >
                    <span>Log out</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>

            <a
                href="{{ route('home') }}"
                class="flex items-center justify-between rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm font-bold text-gray-800 hover:bg-white hover:shadow-sm dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100 dark:hover:bg-gray-900 transition"
            >
                <span>View marketplace</span>
                <svg class="h-4 w-4 text-market-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10" />
                </svg>
            </a>

        </div>
    </aside>
</div>

<!-- Desktop sidebar -->
<aside class="hidden lg:fixed lg:inset-y-0 lg:z-40 lg:flex lg:w-72 lg:flex-col bg-white border-r border-gray-100 dark:border-gray-800 dark:bg-gray-900 shadow-sm">

    <!-- brand -->
    <div class="px-6 py-6 border-b border-gray-100 dark:border-gray-800">
        <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3 group">
            <div class="grid h-10 w-10 place-items-center rounded-2xl bg-market-orange text-white shadow-md group-hover:scale-105 transition">
                <span class="text-sm font-black">OD</span>
            </div>
            <div class="leading-tight">
                <div class="text-sm font-black text-gray-900 dark:text-gray-100">Seller Panel</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">OneDash Express</div>
            </div>
        </a>
    </div>

    <!-- navigation -->
    <div class="flex-1 overflow-y-auto py-3">
        @include('layouts.seller.sidebar-links')
    </div>

    <!-- footer actions -->
    <div class="border-t border-gray-100 dark:border-gray-800 p-4 space-y-3">

        <a
            href="{{ route('seller.products.create') }}"
            class="flex items-center justify-between rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white hover:bg-market-orange/90 transition"
        >
            <span>Add product</span>
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
            </svg>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="flex w-full items-center justify-between rounded-2xl bg-gray-900 px-4 py-3 text-sm font-bold text-white hover:bg-gray-800 transition"
            >
                <span>Log out</span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </button>
        </form>

        <a
            href="{{ route('home') }}"
            class="flex items-center justify-between rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm font-bold text-gray-800 hover:bg-white hover:shadow-sm dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100 dark:hover:bg-gray-900 transition"
        >
            <span>View marketplace</span>
            <svg class="h-4 w-4 text-market-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10" />
            </svg>
        </a>

    </div>
</aside>