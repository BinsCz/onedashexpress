<form method="GET" action="{{ route('search') }}" class="flex-1 max-w-2xl">
    <div class="relative">
        <input 
            type="text" 
            name="q" 
            value="{{ request('q') }}"
            placeholder="Search products..." 
            class="w-full rounded-full border-gray-300 bg-gray-50 py-2 pl-10 pr-4 text-sm focus:border-market-orange focus:ring-market-orange dark:border-gray-700 dark:bg-gray-800 dark:text-white"
        >
        <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
    </div>
</form>
