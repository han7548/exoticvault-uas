<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Catat Barang Masuk / Restock
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.restocks.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Breeder / Supplier *</label>
                            <select name="supplier_id" id="supplier_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="">-- Pilih Supplier --</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                                        {{ $supplier->name }} ({{ $supplier->city }})
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Produk / Satwa *</label>
                            <select name="product_id" id="product_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-supplier="{{ $product->supplier_id }}"
                                            data-stock="{{ $product->stock }}"
                                            @selected(old('product_id') == $product->id)>
                                        {{ $product->name }} &mdash; {{ $product->supplier->name }} (stok: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                            <p id="stock-hint" class="text-xs text-gray-500 mt-1">Pilih supplier terlebih dahulu untuk memfilter produk.</p>
                            @error('product_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jumlah Masuk (unit) *</label>
                            <input type="number" name="qty_added" min="1" value="{{ old('qty_added', 1) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                            @error('qty_added') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga Satuan dari Supplier (Rp) *</label>
                            <input type="number" step="100" min="0" name="unit_cost" value="{{ old('unit_cost') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                            @error('unit_cost') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Barang Masuk</label>
                            <input type="datetime-local" name="restocked_at"
                                   value="{{ old('restocked_at', now()->format('Y-m-d\TH:i')) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
                            @error('restocked_at') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Catatan Batch / Karantina</label>
                            <textarea name="batch_notes" rows="3" placeholder="Contoh: Batch karantina 3 hari, 15 ekor Leopard Gecko juvenile."
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">{{ old('batch_notes') }}</textarea>
                            @error('batch_notes') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.restocks.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-xs font-semibold uppercase hover:bg-gray-300">
                            Batal
                        </a>
                        <button type="submit" class="px-4 py-2 bg-emerald-700 text-white rounded-md text-xs font-semibold uppercase hover:bg-emerald-800">
                            Simpan & Tambah Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const supplierSelect = document.getElementById('supplier_id');
            const productSelect = document.getElementById('product_id');
            const stockHint = document.getElementById('stock-hint');

            const refreshProducts = () => {
                const supplierId = supplierSelect.value;
                let visibleCount = 0;

                Array.from(productSelect.options).forEach((option, index) => {
                    if (index === 0) {
                        return;
                    }

                    const matches = supplierId === '' || option.dataset.supplier === supplierId;
                    option.hidden = !matches;
                    option.disabled = !matches;

                    if (matches) {
                        visibleCount++;
                    }
                });

                if (productSelect.selectedOptions[0]?.disabled) {
                    productSelect.value = '';
                }

                stockHint.textContent = supplierId === ''
                    ? 'Pilih supplier terlebih dahulu untuk memfilter produk.'
                    : `${visibleCount} produk tersedia dari supplier ini.`;
            };

            supplierSelect.addEventListener('change', refreshProducts);
            refreshProducts();
        });
    </script>
</x-app-layout>
