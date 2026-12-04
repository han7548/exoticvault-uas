@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-medium text-gray-700">Kode SKU *</label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" placeholder="Contoh: REP-LG-006"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
        @error('sku') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Satwa / Produk *</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" placeholder="Contoh: Leopard Gecko"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
        @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Morph / Ukuran / Varian</label>
        <input type="text" name="species_morph" value="{{ old('species_morph', $product->species_morph ?? '') }}" placeholder="Contoh: Sunglow / 15 cm"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
        @error('species_morph') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Kategori *</label>
        <select name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Breeder / Supplier *</label>
        <select name="supplier_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
            <option value="">-- Pilih Pemasok --</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(old('supplier_id', $product->supplier_id ?? '') == $supplier->id)>
                    {{ $supplier->name }} ({{ $supplier->city }})
                </option>
            @endforeach
        </select>
        @error('supplier_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Harga (Rp) *</label>
        <input type="number" step="100" name="price" value="{{ old('price', $product->price ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
        @error('price') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Stok Awal *</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
        @error('stock') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Status Ketersediaan *</label>
        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
            <option value="available" @selected(old('status', $product->status ?? 'available') === 'available')>Available</option>
            <option value="quarantine" @selected(old('status', $product->status ?? '') === 'quarantine')>Quarantine (Karantina)</option>
            <option value="out_of_stock" @selected(old('status', $product->status ?? '') === 'out_of_stock')>Out of Stock</option>
        </select>
        @error('status') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Jenis Item *</label>
        <select name="is_live_animal" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
            <option value="1" @selected(old('is_live_animal', isset($product) ? (int)$product->is_live_animal : 1) == 1)>Satwa Hidup (Reptil / Ikan Predator)</option>
            <option value="0" @selected(old('is_live_animal', isset($product) ? (int)$product->is_live_animal : 1) == 0)>Perlengkapan / Pakan (Non-Live)</option>
        </select>
        @error('is_live_animal') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Foto Produk / Satwa (JPG/PNG/WEBP, maks 2MB)</label>
        <input type="file" name="image" accept="image/*"
               class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
        @error('image') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Deskripsi & Catatan Perawatan</label>
        <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-xs font-semibold uppercase hover:bg-gray-300">
        Batal
    </a>
    <button type="submit" class="px-4 py-2 bg-emerald-700 text-white rounded-md text-xs font-semibold uppercase hover:bg-emerald-800">
        Simpan Data
    </button>
</div>
