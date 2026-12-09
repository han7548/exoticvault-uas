<x-public-layout>
    <x-slot name="title">Katalog Satwa & Perlengkapan</x-slot>

    <section class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-10">
        <div class="flex flex-col gap-1">
            <h1 class="text-3xl font-bold text-[#15261d]">Katalog</h1>
            <p class="text-sm text-[#55655c]">{{ $products->total() }} produk tersedia di etalase</p>
        </div>

        <!-- Category Pills + Search & Sort -->
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter kategori">
                <a href="{{ route('catalog.index', array_filter(['search' => request('search'), 'type' => request('type'), 'sort' => request('sort')])) }}"
                   class="rounded-full border px-4 py-2 text-sm font-medium transition-colors {{ ! request('category') ? 'border-[#3a8562] bg-[#3a8562] text-white' : 'border-[#e3e2d8] bg-white text-[#15261d] hover:border-[#3a8562]' }}">
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('catalog.index', array_filter(['category' => $category->id, 'search' => request('search'), 'type' => request('type'), 'sort' => request('sort')])) }}"
                       class="rounded-full border px-4 py-2 text-sm font-medium transition-colors {{ request('category') == $category->id ? 'border-[#3a8562] bg-[#3a8562] text-white' : 'border-[#e3e2d8] bg-white text-[#15261d] hover:border-[#3a8562]' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-wrap items-center gap-2">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                <label class="flex flex-1 items-center gap-2 rounded-full border border-[#e3e2d8] bg-white px-4 py-2 focus-within:border-[#3a8562] md:w-64">
                    <svg class="w-4 h-4 shrink-0 text-[#55655c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3" />
                    </svg>
                    <span class="sr-only">Cari produk</span>
                    <input type="search"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama, morph, atau SKU"
                           class="w-full border-0 bg-transparent p-0 text-sm text-[#15261d] placeholder:text-[#55655c] focus:ring-0">
                </label>

                <select name="sort"
                        onchange="this.form.submit()"
                        aria-label="Urutkan produk"
                        class="rounded-full border border-[#e3e2d8] bg-white px-4 py-2 pr-8 text-sm text-[#15261d] focus:border-[#3a8562] focus:ring-0">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga Terendah</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga Tertinggi</option>
                </select>
            </form>
        </div>

        @if (request()->hasAny(['search', 'category', 'type', 'sort']))
            <div class="flex items-center justify-between text-xs text-[#55655c]">
                <span>Filter aktif diterapkan.</span>
                <a href="{{ route('catalog.index') }}" class="font-medium text-[#3a8562] hover:underline">Reset filter</a>
            </div>
        @endif

        <!-- Product Grid -->
        @if ($products->count())
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($products as $product)
                    @include('public.catalog._product-card', ['product' => $product])
                @endforeach
            </div>

            <div class="pt-4">
                {{ $products->links() }}
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-[#e3e2d8] bg-white p-12 text-center">
                <p class="font-medium text-[#15261d]">Tidak ada produk yang cocok.</p>
                <p class="mt-1 text-sm text-[#55655c]">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="{{ route('catalog.index') }}"
                   class="mt-4 inline-flex items-center rounded-full bg-[#3a8562] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#317253]">
                    Tampilkan semua katalog
                </a>
            </div>
        @endif
    </section>
</x-public-layout>
