<style>
    [x-cloak] { display: none !important; }
</style>

<header x-data="{ sidebarOpen: false }"
    class="sticky top-0 z-30 border-b border-gray-100 bg-white/90 backdrop-blur dark:border-gray-800 dark:bg-gray-900/80">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-3">

            <!-- LEFT -->
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true"
                    class="lg:hidden rounded-xl p-2 text-gray-600 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Logo -->
                <a href="{{ route('rider.dashboard') }}" class="flex items-center gap-2.5">
                    <div class="grid h-11 w-11 place-items-center rounded-full bg-market-orange text-white shadow-sm">
                        <span class="text-base font-black">OD</span>
                    </div>
                    <div>
                        <div class="text-base font-bold leading-tight text-gray-900 dark:text-gray-100">OneDash</div>
                        <div class="text-xs text-gray-500 leading-tight dark:text-gray-400">Local Marketplace</div>
                    </div>
                </a>
            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-2">

                <!-- Theme Toggle -->
                <button type="button" @click="$store.theme?.toggle()"
                    class="inline-flex items-center justify-center rounded-full p-2.5 text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800 transition">

                    <!-- Light -->
                    <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3v2M12 19v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M3 12h2M19 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                        <circle cx="12" cy="12" r="4" />
                    </svg>

                    <!-- Dark -->
                    <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
                    </svg>
                </button>

                <!-- MESSAGE ICON -->
                @php
                    $unreadCount = $deliveryChats->count();
                @endphp
                @if ($unreadCount > 0)
                    <div x-data="{ open: false }" class="relative">
                        <button type="button"
                                @click="open = !open"
                                class="relative inline-flex items-center justify-center rounded-full p-2.5 text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800 transition">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span class="absolute -right-1 -top-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white">
                                {{ $unreadCount }}
                            </span>
                        </button>

                        <div x-cloak
                             x-show="open"
                             @click.outside="open = false"
                             x-transition
                             class="absolute right-0 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] origin-top-right overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-lg dark:border-gray-800 dark:bg-gray-900">

                            <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-800">
                                <div class="text-sm font-bold text-gray-900 dark:text-gray-100">Messages</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $unreadCount }} unread
                                </div>
                            </div>

                            <div class="max-h-80 overflow-y-auto">
                                @foreach ($deliveryChats as $msg)
                                    @php
                                        $delivery = $msg->delivery;
                                        $senderName = $msg->sender?->name ?? 'User';
                                    @endphp
                                    <a href="{{ route('rider.deliveries.show', $delivery) }}"
                                       class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-800 {{ $loop->first ? '' : 'border-t border-gray-100 dark:border-gray-800' }}">
                                        <div class="shrink-0 grid h-9 w-9 place-items-center rounded-full bg-gray-900 text-white text-xs font-bold">
                                            {{ strtoupper(substr($senderName, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $senderName }}</span>
                                                <span class="shrink-0 text-[10px] text-gray-400 dark:text-gray-500">{{ $msg->created_at?->diffForHumans() ?? '' }}</span>
                                            </div>
                                            <div class="mt-0.5 truncate text-xs text-gray-600 dark:text-gray-300">{{ $msg->body }}</div>
                                            <div class="mt-1 text-[11px] text-gray-400 dark:text-gray-500">{{ $delivery->tracking_number }}</div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <button type="button"
                        class="inline-flex items-center justify-center rounded-full p-2.5 text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800 transition">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </button>
                @endif

                <!-- USER DROPDOWN -->
                <div x-data="{ open: false }" class="relative">
                    
                    <!-- BUTTON -->
                    <button @click="open = !open"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-orange-500 to-red-500 px-3 py-2 text-sm font-semibold text-white hover:from-orange-600 hover:to-red-600 hover:shadow-lg hover:scale-105 transition-all duration-200">

                        @if (auth()->user()->avatar_path)
                            <img src="{{ asset('storage/'.auth()->user()->avatar_path) }}"
                                class="h-6 w-6 rounded-full object-cover" />
                        @else
                            <div class="grid h-6 w-6 place-items-center rounded-full bg-white/10 text-xs font-black">
                                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif

                        <span class="hidden sm:inline">
                            My Account
                        </span>

                        <svg class="h-4 w-4 transition-transform"
                            :class="{ 'rotate-180': open }"
                            viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    <!-- DROPDOWN -->
                    <div x-cloak
                        x-show="open"
                        @click.outside="open = false"
                        x-transition
                        class="absolute right-0 mt-2 w-56 max-w-[calc(100vw-2rem)] origin-top-right rounded-2xl border border-gray-100 bg-white shadow-lg dark:border-gray-800 dark:bg-gray-900">

                        <div class="px-4 py-3">
                            <div class="truncate text-sm font-bold text-gray-900 dark:text-gray-100">
                                {{ auth()->user()->name }}
                            </div>
                            <div class="truncate text-xs text-gray-500 dark:text-gray-400">
                                {{ auth()->user()->email }}
                            </div>
                        </div>

                        <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

                        <div class="py-2 text-sm">
                            <a href="{{ route('rider.dashboard') }}"
                                class="block px-4 py-2 font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">
                                Dashboard
                            </a>
                            <a href="{{ route('rider.deliveries.index') }}"
                                class="block px-4 py-2 font-semibold text-gray-700 hover:bg-orange-50 hover:text-market-red dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-red-400 transition-colors">
                                Deliveries
                            </a>
                        </div>

                        <div class="h-px bg-gray-100 dark:bg-gray-800"></div>

                        <form method="POST" action="{{ route('logout') }}" class="p-2">
                            @csrf
                            <button type="submit"
                                class="w-full rounded-xl bg-market-red px-4 py-2 text-left text-sm font-bold text-white hover:bg-red-700 hover:shadow-md transition-all">
                                Log out
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</header>