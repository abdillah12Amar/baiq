@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full border-gray-300 focus:border-primary focus:ring-primary rounded-2xl shadow-sm px-4 py-3 min-h-[48px] text-base sm:text-sm']) }}>
