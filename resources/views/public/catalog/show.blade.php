@php
    $isAvailable = $product->status === 'available' && $product->stock > 0;
@endphp

<x-public-layout>
    <x-slot name="title">{{ $product->name }}</x-slot>

    <section class="mx-auto flex max-w-6xl flex-col gap-8 px-4 py-10">
        <!-- Back Link -->
        <a href="{{ route('catalog.index') }}"
           class="flex w-fit items-center gap-2 text-sm text-[#55655c] transition-colors hover:text-[#15261d]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m12 19-7-7 7-7M19 12H5" />
            </svg>
            Kembali ke katalog
        </a>

        <!-- Main Detail Grid -->
        <div class="grid gap-10 md:grid-cols-2">
            <!-- Photo -->
            <div class="relative aspect-square overflow-hidden rounded-3xl border border-[#e3e2d8] bg-[#efeee6]">
                @if ($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}"
                         alt="{{ $product->name }}"
                         class="h-full w-full object-cover">
                @else
                    <div class="flex h-full w-full flex-col items-center justify-center text-[#55655c]/60">
                        <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="text-sm">Belum ada foto produk</span>
                    </div>
                @endif
            </div>

            <!-- Info -->
            <div class="flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="w-fit rounded-full bg-[#2eb85c]/15 px-3 py-1 text-xs font-medium text-[#3a8562]">
                            {{ $product->category?->name ?? 'Umum' }}
                        </span>
                        <span class="w-fit rounded-full px-3 py-1 text-xs font-medium {{ $isAvailable ? 'bg-white border border-[#e3e2d8] text-[#15261d]' : 'bg-[#c2410c]/10 text-[#c2410c]' }}">
                            {{ $isAvailable ? "Stok: {$product->stock}" : 'Stok habis' }}
                        </span>
                    </div>

                    <h1 class="text-3xl font-bold text-[#15261d]">{{ $product->name }}</h1>

                    @if ($product->species_morph)
                        <p class="italic text-[#55655c]">{{ $product->species_morph }}</p>
                    @endif

                    <p class="text-2xl font-semibold text-[#3a8562]">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>

                <p class="leading-relaxed text-[#15261d]/90 whitespace-pre-line">
                    {{ $product->description ?: 'Belum ada deskripsi tambahan untuk produk ini.' }}
                </p>

                <!-- Spec Cards -->
                <dl class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1 rounded-xl border border-[#e3e2d8] bg-white p-3.5">
                        <dt class="text-xs text-[#55655c]">Kode SKU</dt>
                        <dd class="font-medium text-[#15261d]">{{ $product->sku }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 rounded-xl border border-[#e3e2d8] bg-white p-3.5">
                        <dt class="text-xs text-[#55655c]">Jenis Produk</dt>
                        <dd class="font-medium text-[#15261d]">{{ $product->is_live_animal ? 'Satwa Hidup' : 'Perlengkapan / Pakan' }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 rounded-xl border border-[#e3e2d8] bg-white p-3.5">
                        <dt class="text-xs text-[#55655c]">Penangkar / Supplier</dt>
                        <dd class="font-medium text-[#15261d]">{{ $product->supplier?->name ?? 'ExoticVault Official' }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 rounded-xl border border-[#e3e2d8] bg-white p-3.5">
                        <dt class="text-xs text-[#55655c]">Ketersediaan</dt>
                        <dd class="font-medium {{ $isAvailable ? 'text-[#3a8562]' : 'text-[#c2410c]' }}">
                            {{ $isAvailable ? "Tersedia ({$product->stock} unit)" : 'Habis' }}
                        </dd>
                    </div>
                </dl>

                @if ($product->is_live_animal)
                    <div class="rounded-2xl border border-[#e3e2d8] bg-[#efeee6] p-4 text-xs leading-relaxed text-[#55655c]">
                        <strong class="text-[#15261d]">Catatan Pengiriman Satwa Hidup:</strong> Direkomendasikan memakai kurir instan, layanan semalam (ONS), atau ambil langsung di toko. Klaim garansi DOA wajib menyertakan video unboxing tanpa jeda.
                    </div>
                @endif

                <!-- CTA Action -->
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    @if (! $isAvailable)
                        <button type="button" disabled
                                class="rounded-full bg-[#efeee6] px-6 py-3 text-sm font-medium text-[#55655c] cursor-not-allowed">
                            Stok sedang habis
                        </button>
                    @else
                        @guest
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center rounded-full bg-[#3a8562] px-6 py-3 text-sm font-medium text-white transition-colors hover:bg-[#317253]">
                                Masuk untuk memesan
                            </a>
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center rounded-full border border-[#e3e2d8] bg-white px-5 py-3 text-sm font-medium text-[#15261d] transition-colors hover:border-[#3a8562]">
                                Daftar akun
                            </a>
                        @else
                            @if (Auth::user()->role?->name === 'customer')
                                <a href="{{ route('customer.orders.create') }}"
                                   class="inline-flex items-center gap-2 rounded-full bg-[#3a8562] px-6 py-3 text-sm font-medium text-white transition-colors hover:bg-[#317253]">
                                    Pesan sekarang
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                                    </svg>
                                </a>
                            @else
                                <p class="rounded-xl bg-[#efeee6] px-4 py-3 text-sm text-[#55655c]">
                                    Anda masuk sebagai <strong>{{ Auth::user()->role?->name }}</strong>. Masuk sebagai Pelanggan untuk memesan produk ini.
                                </p>
                            @endif
                        @endguest
                    @endif
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if ($relatedProducts->count())
            <div class="mt-6 flex flex-col gap-5 border-t border-[#e3e2d8] pt-10">
                <div class="flex items-end justify-between">
                    <h2 class="text-xl font-semibold text-[#15261d]">Produk serupa di {{ $product->category?->name }}</h2>
                    <a href="{{ route('catalog.index', ['category' => $product->category_id]) }}"
                       class="text-sm font-medium text-[#3a8562] hover:underline">
                        Lihat kategori ini
                    </a>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedProducts as $related)
                        @include('public.catalog._product-card', ['product' => $related])
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-public-layout>
