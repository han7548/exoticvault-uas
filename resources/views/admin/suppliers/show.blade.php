<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Breeder / Supplier: {{ $supplier->name }}
            </h2>
            <a href="{{ route('admin.suppliers.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Kembali ke Daftar</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Kontak Person:</span>
                        <strong class="block text-gray-900">{{ $supplier->contact_person }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500">Telepon:</span>
                        <strong class="block text-gray-900">{{ $supplier->phone }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500">Kota:</span>
                        <strong class="block text-gray-900">{{ $supplier->city }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500">Spesialisasi:</span>
                        <strong class="block text-gray-900">{{ $supplier->specialty ?? '-' }}</strong>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-4">
                    <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-4">
                        <div class="text-xs uppercase text-emerald-700 font-semibold">Produk Terdaftar</div>
                        <div class="text-2xl font-bold text-emerald-900">{{ $supplier->products_count }}</div>
                    </div>
                    <div class="rounded-lg bg-amber-50 border border-amber-200 p-4">
                        <div class="text-xs uppercase text-amber-700 font-semibold">Riwayat Restock</div>
                        <div class="text-2xl font-bold text-amber-900">{{ $supplier->restocks_count }}</div>
                    </div>
                </div>

                <div class="mt-6 flex gap-3">
                    <a href="{{ route('admin.suppliers.edit', $supplier) }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded-md text-xs font-semibold uppercase hover:bg-indigo-700">
                        Edit Supplier
                    </a>
                    <a href="{{ route('admin.restocks.create') }}"
                       class="px-4 py-2 bg-emerald-700 text-white rounded-md text-xs font-semibold uppercase hover:bg-emerald-800">
                        Catat Restock
                    </a>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-800">Produk dari Supplier Ini</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 text-left">SKU</th>
                                <th class="px-4 py-3 text-left">Produk</th>
                                <th class="px-4 py-3 text-left">Kategori</th>
                                <th class="px-4 py-3 text-center">Stok</th>
                                <th class="px-4 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($products as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $product->sku }}</td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.products.show', $product) }}" class="font-semibold text-gray-900 hover:text-emerald-700">
                                            {{ $product->name }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $product->category->name }}</td>
                                    <td class="px-4 py-3 text-center font-semibold">{{ $product->stock }}</td>
                                    <td class="px-4 py-3 text-center">{{ ucfirst(str_replace('_', ' ', $product->status)) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada produk dari supplier ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-800">Riwayat Restock Terakhir</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-left">Produk</th>
                                <th class="px-4 py-3 text-center">Qty</th>
                                <th class="px-4 py-3 text-right">Harga Satuan</th>
                                <th class="px-4 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($restocks as $restock)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-600">{{ $restock->restocked_at?->format('d M Y') }}</td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.restocks.show', $restock) }}" class="font-medium text-gray-900 hover:text-emerald-700">
                                            {{ $restock->product->name }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-center font-semibold">{{ $restock->qty_added }}</td>
                                    <td class="px-4 py-3 text-right">Rp {{ number_format($restock->unit_cost, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right font-medium">Rp {{ number_format($restock->unit_cost * $restock->qty_added, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada riwayat restock dari supplier ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
