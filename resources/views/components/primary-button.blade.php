<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-market-orange border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-market-orange/90 active:bg-market-orange focus:outline-none focus:ring-2 focus:ring-market-orange/30 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
