<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-market-orange border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-market-red hover:shadow-lg hover:scale-105 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2 transition-all duration-200 ease-in-out']) }}>
    {{ $slot }}
</button>
