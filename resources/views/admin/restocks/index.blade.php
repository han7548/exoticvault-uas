<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Transaksi: Restock & Karantina Masuk (T3)
                </h2>
                <p class="text-sm text-gray-500">Catat barang masuk dari breeder dan pantau penambahan stok otomatis.</p>
            </div>
            <a href="{{ route('admin.restocks.create') }}"
               class="inline-flex items-center px-4 py-2 bg-emerald-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-800 transition">
                + Catat Barang Masuk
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

            <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                <form method="GET" action="{{ route('admin.restocks.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                    <select name="supplier_id" class="rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600 text-sm">
                        <option value="">-- Semua Supplier --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="product_id" class="rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600 text-sm">
                        <option value="">-- Semua Produk --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>

                    <input type="date" name="date_from" value="{{ request('date_from') }}" placeholder="Dari tanggal"
                           class="rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600 text-sm">

                    <input type="date" name="date_to" value="{{ request('date_to') }}" placeholder="Sampai tanggal"
                           class="rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600 text-sm">

                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                        Filter
                    </button>
                    <a href="{{ route('admin.restocks.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-xs font-semibold uppercase rounded-md hover:bg-gray-300 flex items-center justify-center">
                        Reset
                    </a>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-left">Produk</th>
                                <th class="px-4 py-3 text-left">Supplier</th>
                                <th class="px-4 py-3 text-center">Qty Masuk</th>
                                <th class="px-4 py-3 text-right">Harga Satuan</th>
                                <th class="px-4 py-3 text-right">Total</th>
                                <th class="px-4 py-3 text-left">Diterima Oleh</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($restocks as $restock)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
                                        {{ $restock->restocked_at?->format('d M Y') ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-gray-900">{{ $restock->product->name }}</div>
                                        <div class="text-xs font-mono text-gray-500">{{ $restock->product->sku }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $restock->supplier->name }}</td>
                                    <td class="px-4 py-3 text-center font-semibold text-emerald-700">+{{ $restock->qty_added }}</td>
                                    <td class="px-4 py-3 text-right">Rp {{ number_format($restock->unit_cost, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right font-medium">
                                        Rp {{ number_format($restock->unit_cost * $restock->qty_added, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $restock->receivedBy->name }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.restocks.show', $restock) }}" class="text-gray-600 hover:text-gray-900 font-medium">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                        Belum ada transaksi restock yang sesuai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-gray-200">
                    {{ $restocks->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
