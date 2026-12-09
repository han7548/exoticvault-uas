<x-public-layout>
    <x-slot name="title">Beranda</x-slot>

    <!-- Hero Section -->
    <section class="mx-auto grid max-w-6xl gap-10 px-4 pb-16 pt-10 md:grid-cols-2 md:items-center md:pt-14">
        <div class="flex flex-col gap-6">
            <p class="w-fit rounded-full bg-[#2eb85c]/15 px-3.5 py-1 text-sm font-medium text-[#3a8562]">
                Reptil · Ikan Predator · Perlengkapan Kandang
            </p>
            <h1 class="text-4xl font-bold leading-tight tracking-tight text-[#15261d] md:text-5xl">
                Habitat yang tepat dimulai dari <span class="text-[#2eb85c]">rumah</span> yang tepat.
            </h1>
            <p class="max-w-md leading-relaxed text-[#55655c]">
                Temukan satwa eksotis hasil penangkaran legal beserta perlengkapannya, lengkap dengan pengiriman khusus satwa hidup dan garansi DOA.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#3a8562] px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-[#317253]">
                    Jelajahi katalog
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </a>

                @guest
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center rounded-full border border-[#e3e2d8] bg-white px-5 py-3 text-sm font-medium text-[#15261d] transition-colors hover:border-[#3a8562]">
                        Sign Up
                    </a>
                @else
                    @if (Auth::user()->role?->name === 'admin')
                        <a href="{{ route('admin.orders.index') }}"
                           class="inline-flex items-center rounded-full border border-[#e3e2d8] bg-white px-5 py-3 text-sm font-medium text-[#15261d] transition-colors hover:border-[#3a8562]">
                            Kelola Pesanan
                        </a>
                    @elseif (Auth::user()->role?->name === 'courier')
                        <a href="{{ route('courier.deliveries.index') }}"
                           class="inline-flex items-center rounded-full border border-[#e3e2d8] bg-white px-5 py-3 text-sm font-medium text-[#15261d] transition-colors hover:border-[#3a8562]">
                            Tugas Pengiriman
                        </a>
                    @else
                        <a href="{{ route('customer.orders.index') }}"
                           class="inline-flex items-center rounded-full border border-[#e3e2d8] bg-white px-5 py-3 text-sm font-medium text-[#15261d] transition-colors hover:border-[#3a8562]">
                            Pesanan Saya
                        </a>
                    @endif
                @endguest
            </div>

            <ul class="flex flex-wrap gap-x-6 gap-y-2 pt-2">
                <li class="flex items-center gap-2 text-sm text-[#55655c]">
                    <svg class="w-4 h-4 text-[#2eb85c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                    </svg>
                    Penangkar terverifikasi
                </li>
                <li class="flex items-center gap-2 text-sm text-[#55655c]">
                    <svg class="w-4 h-4 text-[#2eb85c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z" />
                    </svg>
                    Lolos tahap karantina
                </li>
                <li class="flex items-center gap-2 text-sm text-[#55655c]">
                    <svg class="w-4 h-4 text-[#2eb85c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 18H9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14" />
                        <circle cx="17" cy="18" r="2" />
                        <circle cx="7" cy="18" r="2" />
                    </svg>
                    Kurir khusus & garansi DOA
                </li>
            </ul>
        </div>

        <div class="relative aspect-[4/3] overflow-hidden rounded-3xl border border-[#e3e2d8] bg-[#efeee6]">
            @if (file_exists(public_path('images/hero.png')))
                <img src="{{ asset('images/hero.png') }}"
                     alt="Terrarium bioaktif dan satwa eksotis ExoticVault"
                     class="h-full w-full object-cover">
            @else
                <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-[#3a8562] to-[#15261d] p-8 text-center text-white">
                    <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-medium uppercase tracking-wider mb-3">ExoticVault Storefront</span>
                    <p class="text-2xl font-bold">{{ $totalAvailable }} Produk Siap Kirim</p>
                    <p class="mt-2 max-w-xs text-sm text-white/80">
                        Salin <code class="rounded bg-white/15 px-1.5 py-0.5 text-xs">hero.png</code> ke <code class="rounded bg-white/15 px-1.5 py-0.5 text-xs">public/images/</code> untuk menampilkan banner foto.
                    </p>
                </div>
            @endif
        </div>
    </section>

    <!-- Category Grid -->
    @if ($categories->count())
        <section aria-labelledby="kategori-title" class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-10">
            <div class="flex items-end justify-between gap-4">
                <h2 id="kategori-title" class="text-2xl font-semibold text-[#15261d]">
                    Belanja per kategori
                </h2>
                <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-[#3a8562] hover:underline">
                    Semua produk
                </a>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($categories as $category)
                    @php
                        $count = $categoryCounts[$category->id] ?? 0;
                    @endphp
                    <a href="{{ route('catalog.index', ['category' => $category->id]) }}"
                       class="group flex items-start gap-4 rounded-2xl border border-[#e3e2d8] bg-white p-4 transition-colors hover:border-[#3a8562]">
                        <span class="flex w-12 h-12 shrink-0 items-center justify-center rounded-xl bg-[#2eb85c]/15 text-[#3a8562] transition-colors group-hover:bg-[#3a8562] group-hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                            </svg>
                        </span>
                        <span class="flex flex-col gap-1">
                            <span class="font-semibold text-[#15261d] group-hover:text-[#3a8562]">{{ $category->name }}</span>
                            <span class="text-xs leading-relaxed text-[#55655c] line-clamp-2">
                                {{ $category->description ?: 'Koleksi pilihan di kategori ' . $category->name . '.' }}
                            </span>
                            <span class="mt-1 text-xs font-medium text-[#3a8562]">{{ $count }} produk</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Featured Products -->
    <section aria-labelledby="pilihan-title" class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-10">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 id="pilihan-title" class="text-2xl font-semibold text-[#15261d]">
                    Pilihan minggu ini
                </h2>
                <p class="mt-1 text-sm text-[#55655c]">{{ $totalAvailable }} satwa & perlengkapan siap kirim</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-[#3a8562] hover:underline">
                Lihat semua
            </a>
        </div>

        @if ($featuredProducts->count())
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($featuredProducts as $product)
                    @include('public.catalog._product-card', ['product' => $product])
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-[#e3e2d8] bg-white p-10 text-center text-sm text-[#55655c]">
                Belum ada produk tersedia saat ini.
            </div>
        @endif
    </section>
</x-public-layout>