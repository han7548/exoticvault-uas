<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nama Kategori <span class="text-red-500">*</span></label>
        <input id="name"
               name="name"
               type="text"
               value="{{ old('name', $category->name ?? '') }}"
               placeholder="Contoh: Reptil & Amfibi"
               required
               autofocus
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600 text-sm">
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-start gap-3">
        <input type="hidden" name="requires_special_shipping" value="0">
        <input id="requires_special_shipping"
               name="requires_special_shipping"
               type="checkbox"
               value="1"
               {{ old('requires_special_shipping', $category->requires_special_shipping ?? false) ? 'checked' : '' }}
               class="mt-1 rounded border-gray-300 text-emerald-700 shadow-sm focus:ring-emerald-600">
        <label for="requires_special_shipping" class="text-sm text-gray-700">
            <span class="font-medium">Memerlukan Pengiriman Khusus</span>
            <span class="block text-xs text-gray-500">Centang jika kategori ini mencakup satwa hidup yang membutuhkan penanganan kurir khusus.</span>
        </label>
    </div>

    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
        <a href="{{ route('admin.categories.index') }}"
           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-xs font-semibold uppercase hover:bg-gray-300 transition">
            Batal
        </a>
        <button type="submit"
                class="px-4 py-2 bg-emerald-700 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-emerald-800 transition">
            {{ $submitLabel ?? 'Simpan' }}
        </button>
    </div>
</div>
