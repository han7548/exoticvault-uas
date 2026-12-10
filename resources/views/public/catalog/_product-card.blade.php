@php
    $isAvailable = $product->status === 'available' && $product->stock > 0;
@endphp

<article class="group flex flex-col overflow-hidden rounded-2xl border border-[#e3e2d8] bg-white transition-colors hover:border-[#3a8562]/50">
    <a href="{{ route('catalog.show', $product) }}" class="relative block aspect-square overflow-hidden bg-[#efeee6]">
        @if ($product->image_path)
            <img src="{{ asset('storage/' . $product->image_path) }}"
                 alt="{{ $product->name }}"
                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="flex h-full w-full flex-col items-center justify-center text-[#55655c]/60">
                <svg class="w-10 h-10 mb-1.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-xs">Belum ada foto</span>
            </div>
        @endif

        <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-xs font-medium text-[#3a8562] shadow-sm">
            {{ $product->category?->name ?? ($product->is_live_animal ? 'Satwa Hidup' : 'Perlengkapan') }}
        </span>

        @if (! $isAvailable)
            <div class="absolute inset-0 flex items-center justify-center bg-[#15261d]/50">
                <span class="rounded-full bg-[#c2410c] px-3 py-1 text-xs font-semibold text-white">
                    Stok Habis
                </span>
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col gap-3 p-4">
        <div class="flex flex-col gap-1">
            <a href="{{ route('catalog.show', $product) }}" class="font-semibold leading-snug text-[#15261d] hover:text-[#3a8562]">
                {{ $product->name }}
            </a>
            @if ($product->species_morph)
                <p class="text-xs italic text-[#55655c] line-clamp-1">{{ $product->species_morph }}</p>
            @endif
            <p class="flex items-center gap-1 text-xs text-[#55655c]">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span class="truncate">{{ $product->sku }} · stok {{ $product->stock }}</span>
            </p>
        </div>

        <div class="mt-auto flex items-center justify-between gap-2 pt-1">
            <p class="font-semibold text-[#3a8562]">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>
            <a href="{{ route('catalog.show', $product) }}"
               aria-label="Lihat detail {{ $product->name }}"
               class="flex w-9 h-9 items-center justify-center rounded-full {{ $isAvailable ? 'bg-[#2eb85c] text-white hover:bg-[#3a8562]' : 'bg-[#efeee6] text-[#55655c]' }} transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>
        </div>
    </div>
</article>
