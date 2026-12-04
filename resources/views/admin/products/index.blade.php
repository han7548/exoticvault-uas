<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Master Data: Produk & Satwa (M1)
                </h2>
                <p class="text-sm text-gray-500">Kelola katalog reptil, ikan predator, pakan, dan perlengkapan kandang.</p>
            </div>
            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center px-4 py-2 bg-emerald-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-800 transition">
                + Tambah Produk / Satwa
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Search & Filter Bar -->
            <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                <form method="GET" action="{{ route('admin.products.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama, morph, atau SKU..."
                           class="rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600 text-sm">

                    <select name="category_id" class="rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600 text-sm">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600 text-sm">
                        <option value="">-- Semua Status --</option>
                        <option value="available" @selected(request('status') === 'available')>Available</option>
                        <option value="quarantine" @selected(request('status') === 'quarantine')>Quarantine</option>
                        <option value="out_of_stock" @selected(request('status') === 'out_of_stock')>Out of Stock</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                            Filter
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-xs font-semibold uppercase rounded-md hover:bg-gray-300 flex items-center">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Products Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 text-left">SKU & Satwa/Produk</th>
                                <th class="px-4 py-3 text-left">Kategori</th>
                                <th class="px-4 py-3 text-left">Breeder / Supplier</th>
                                <th class="px-4 py-3 text-right">Harga</th>
                                <th class="px-4 py-3 text-center">Stok</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($products as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            @if ($product->image_path)
                                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded object-cover border">
                                            @else
                                                <div class="w-12 h-12 rounded bg-gray-100 border flex items-center justify-center text-xs text-gray-400">No Img</div>
                                            @endif
                                            <div>
                                                <span class="text-xs font-mono text-gray-500">{{ $product->sku }}</span>
                                                <div class="font-semibold text-gray-900">{{ $product->name }}</div>
                                                @if ($product->species_morph)
                                                    <div class="text-xs text-gray-500">{{ $product->species_morph }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700">
                                        {{ $product->category->name }}
                                        @if ($product->is_live_animal)
                                            <span class="block text-xs text-amber-700 font-medium">Satwa Hidup</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $product->supplier->name }}</td>
                                    <td class="px-4 py-3 text-right font-medium text-gray-900">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center font-semibold">
                                        {{ $product->stock }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @php
                                            $badge = match($product->status) {
                                                'available' => 'bg-emerald-100 text-emerald-800',
                                                'quarantine' => 'bg-amber-100 text-amber-800',
                                                'out_of_stock' => 'bg-red-100 text-red-800',
                                            };
                                        @endphp
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                            {{ ucfirst(str_replace('_', ' ', $product->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.products.show', $product) }}" class="text-gray-600 hover:text-gray-900 font-medium">Detail</a>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus {{ $product->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        Belum ada data produk atau satwa yang sesuai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-gray-200">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
