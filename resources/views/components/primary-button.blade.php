<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-full bg-[#3a8562] px-5 py-2 text-xs font-semibold uppercase tracking-wider text-white transition-colors hover:bg-[#317253] focus:outline-none focus:ring-2 focus:ring-[#2eb85c] focus:ring-offset-2 active:bg-[#275c43] disabled:opacity-50']) }}>
    {{ $slot }}
</button>
