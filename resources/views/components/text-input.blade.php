@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-[#e3e2d8] bg-white text-[#15261d] shadow-sm focus:border-[#3a8562] focus:ring-[#3a8562]']) }}>
