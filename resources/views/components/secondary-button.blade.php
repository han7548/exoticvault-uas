<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-full border border-[#e3e2d8] bg-white px-5 py-2 text-xs font-semibold uppercase tracking-wider text-[#15261d] transition-colors hover:border-[#3a8562] hover:text-[#3a8562] focus:outline-none focus:ring-2 focus:ring-[#2eb85c] focus:ring-offset-2 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
