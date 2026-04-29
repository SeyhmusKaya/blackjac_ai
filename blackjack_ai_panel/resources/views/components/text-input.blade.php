@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-gray-950/50 border-white/10 text-white placeholder-gray-500 focus:border-emerald-500 focus:ring-emerald-500 rounded-md shadow-sm']) }}>