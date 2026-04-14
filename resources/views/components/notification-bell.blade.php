<div x-data="{ notifications: [], unreadCount: 0, init() { this.connectEcho(); } }"
     class="relative">
    <!-- Bell Icon -->
    <button @click="notifications = []; unreadCount = 0" 
            class="relative p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        <span x-show="unreadCount > 0" 
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 transform scale-95"
              x-transition:enter-end="opacity-100 transform scale-100"
              x-transition:leave="transition ease-in duration-250"
              x-transition:leave-start="opacity-100 transform scale-100"
              x-transition:leave-end="opacity-0 transform scale-95"
              :class="{'bg-red-500': unreadCount > 0}"
              class="absolute -top-1 -right-1 block h-4 w-4 rounded-full text-xs font-bold text-white flex items-center justify-center shadow-lg border-2 border-white">
            {{ $unreadCount ?? 0 }}
        </span>
    </button>

    <!-- Dropdown List -->
    <div x-show="notifications.length > 0" 
         x-transition @click.away="notifications = []"
         class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 dark:bg-gray-900 dark:border-gray-800 z-50 max-h-96 overflow-y-auto"
         style="top: calc(100% + 8px)">
        <template x-for="notification in notifications" :key="notification.id">
            <div class="p-4 border-b border-gray-100 last:border-b-0 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                <div class="text-sm font-semibold text-gray-900 dark:text-gray-100" x-text="notification.order.order_number"></div>
                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1" x-text="notification.message"></div>
                <div class="text-xs text-gray-400 mt-1" x-text="new Date(notification.timestamp).toLocaleString()"></div>
                <div class="mt-2 space-x-2">
                    <a :href="'/orders/' + notification.order.id" 
                       class="inline-block px-3 py-1 rounded-xl text-xs font-bold text-white bg-market-orange hover:bg-market-orange/90">
                        View
                    </a>
                </div>
            </div>
        </template>
        <div x-show="notifications.length === 0" class="p-4 text-center text-sm text-gray-500 dark:text-gray-400">
            No new notifications
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('notificationBell', () => ({
        notifications: [],
        unreadCount: 0,
        connectEcho() {
            if (typeof Echo === 'undefined') return;
            
            // Listen for new orders
            Echo.private(`user.${window.Laravel.user.id}`)
                .listen('.order.placed', (e) => {
                    this.notifications.unshift({
                        id: Date.now(),
                        order: e.order,
                        message: `New order #${e.order.order_number} from ${e.order.customer.name}`,
                        timestamp: new Date().toISOString()
                    });
                    this.unreadCount++;
                });
                
            // Shop channel for sellers
            @if(auth()->user()->isSeller())
            Echo.private(`shop.${window.Laravel.user.shop.id}`)
                .listen('.order.placed', (e) => {
                    this.notifications.unshift({
                        id: Date.now(),
                        order: e.order,
                        message: `New order #${e.order.order_number} from ${e.order.customer.name}`,
                        timestamp: new Date().toISOString()
                    });
                    this.unreadCount++;
                });
            @endif
        }
    }));
});
</script>

