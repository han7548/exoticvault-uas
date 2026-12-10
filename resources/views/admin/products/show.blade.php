<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Produk: {{ $product->name }}
            </h2>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Kembali ke Daftar</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    @if ($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full rounded-lg border object-cover">
                    @else
                        <div class="w-full h-48 rounded-lg bg-gray-100 border flex items-center justify-center text-gray-400">Belum ada foto</div>
                    @endif
                </div>
                <div class="md:col-span-2 space-y-3 text-sm">
                    <div class="text-xs font-mono text-gray-500">SKU: {{ $product->sku }}</div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h3>
                    @if ($product->species_morph)
                        <p class="text-gray-600 font-medium">Morph / Varian: {{ $product->species_morph }}</p>
                    @endif
                    <div class="text-xl font-semibold text-emerald-700">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <div class="grid grid-cols-2 gap-2 pt-2 border-t">
                        <div><span class="text-gray-500">Kategori:</span> <strong>{{ $product->category->name }}</strong></div>
                        <div><span class="text-gray-500">Pemasok:</span> <strong>{{ $product->supplier->name }}</strong></div>
                        <div><span class="text-gray-500">Stok:</span> <strong>{{ $product->stock }} unit</strong></div>
                        <div><span class="text-gray-500">Status:</span> <strong>{{ ucfirst(str_replace('_', ' ', $product->status)) }}</strong></div>
                    </div>
                    <div class="pt-2 border-t">
                        <span class="text-gray-500 block mb-1">Deskripsi & Catatan Perawatan:</span>
                        <p class="text-gray-700">{{ $product->description ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
