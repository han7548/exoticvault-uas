<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Restock #{{ $restock->id }}
            </h2>
            <a href="{{ route('admin.restocks.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Kembali ke Daftar</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4 text-sm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="text-gray-500">Tanggal Barang Masuk:</span>
                        <strong class="block text-gray-900">{{ $restock->restocked_at?->format('d M Y H:i') ?? '-' }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500">Diterima Oleh:</span>
                        <strong class="block text-gray-900">{{ $restock->receivedBy->name }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500">Supplier:</span>
                        <a href="{{ route('admin.suppliers.show', $restock->supplier) }}" class="block font-semibold text-emerald-700 hover:underline">
                            {{ $restock->supplier->name }}
                        </a>
                    </div>
                    <div>
                        <span class="text-gray-500">Produk:</span>
                        <a href="{{ route('admin.products.show', $restock->product) }}" class="block font-semibold text-emerald-700 hover:underline">
                            {{ $restock->product->name }} ({{ $restock->product->sku }})
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t">
                    <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-4">
                        <div class="text-xs uppercase text-emerald-700 font-semibold">Jumlah Masuk</div>
                        <div class="text-2xl font-bold text-emerald-900">+{{ $restock->qty_added }}</div>
                    </div>
                    <div class="rounded-lg bg-gray-50 border border-gray-200 p-4">
                        <div class="text-xs uppercase text-gray-600 font-semibold">Harga Satuan</div>
                        <div class="text-lg font-bold text-gray-900">Rp {{ number_format($restock->unit_cost, 0, ',', '.') }}</div>
                    </div>
                    <div class="rounded-lg bg-amber-50 border border-amber-200 p-4">
                        <div class="text-xs uppercase text-amber-700 font-semibold">Total Belanja</div>
                        <div class="text-lg font-bold text-amber-900">Rp {{ number_format($restock->unit_cost * $restock->qty_added, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="pt-4 border-t">
                    <span class="text-gray-500 block mb-1">Catatan Batch / Karantina:</span>
                    <p class="text-gray-700">{{ $restock->batch_notes ?? '-' }}</p>
                </div>

                <div class="pt-4 border-t text-xs text-gray-500">
                    Stok produk saat ini: <strong class="text-gray-800">{{ $restock->product->stock }} unit</strong>
                    &middot; Status: <strong class="text-gray-800">{{ ucfirst(str_replace('_', ' ', $restock->product->status)) }}</strong>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
