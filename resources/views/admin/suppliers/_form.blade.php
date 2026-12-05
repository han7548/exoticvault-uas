@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Nama Breeder / Supplier *</label>
        <input type="text" name="name" value="{{ old('name', $supplier->name ?? '') }}" placeholder="Contoh: Surabaya Gecko & Reptile Farm"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
        @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Kontak Person *</label>
        <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person ?? '') }}" placeholder="Contoh: Hendra Wijaya"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
        @error('contact_person') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nomor Telepon *</label>
        <input type="text" name="phone" value="{{ old('phone', $supplier->phone ?? '') }}" placeholder="Contoh: 081234567890"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
        @error('phone') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Kota *</label>
        <input type="text" name="city" value="{{ old('city', $supplier->city ?? '') }}" placeholder="Contoh: Surabaya"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
        @error('city') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Spesialisasi</label>
        <input type="text" name="specialty" value="{{ old('specialty', $supplier->specialty ?? '') }}" placeholder="Contoh: Leopard Gecko & Ball Python"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
        @error('specialty') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('admin.suppliers.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-xs font-semibold uppercase hover:bg-gray-300">
        Batal
    </a>
    <button type="submit" class="px-4 py-2 bg-emerald-700 text-white rounded-md text-xs font-semibold uppercase hover:bg-emerald-800">
        Simpan Data
    </button>
</div>
