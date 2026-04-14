@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-market-orange focus:ring-market-orange/20 rounded-xl shadow-sm']) }}>
