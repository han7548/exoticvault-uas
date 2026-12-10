<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajukan Klaim Garansi DOA / Kerusakan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-800 rounded-md text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('customer.warranty-claims.store') }}"
                      enctype="multipart/form-data"
                      class="space-y-4">
                    @csrf

                    <div>
                        <label for="order_item_id" class="block text-sm font-medium text-gray-700">
                            Item Pesanan (`order_item_id`)
                        </label>
                        @if (isset($completedOrderItems) && $completedOrderItems->isNotEmpty())
                            <select name="order_item_id" id="order_item_id" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @foreach ($completedOrderItems as $item)
                                    <option value="{{ $item->id }}" @selected(old('order_item_id') == $item->id)>
                                        Item #{{ $item->id }} — Order #{{ $item->order_id }}{{ isset($item->product_name) ? ' (' . $item->product_name . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input type="number" name="order_item_id" id="order_item_id"
                                   value="{{ old('order_item_id', 1) }}" required min="1"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @endif
                    </div>

                    <div>
                        <label for="issue_type" class="block text-sm font-medium text-gray-700">
                            Jenis Masalah (`issue_type`)
                        </label>
                        <select name="issue_type" id="issue_type" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="doa" @selected(old('issue_type') === 'doa')>DOA (Dead on Arrival)</option>
                            <option value="injury" @selected(old('issue_type') === 'injury')>Satwa Luka / Sakit</option>
                            <option value="damaged_item" @selected(old('issue_type') === 'damaged_item')>Barang / Perlengkapan Rusak</option>
                            <option value="wrong_item" @selected(old('issue_type') === 'wrong_item')>Item Tidak Sesuai Pesanan</option>
                        </select>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">
                            Deskripsi / Kronologi Klaim (`description`)
                        </label>
                        <textarea name="description" id="description" rows="4" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                  placeholder="Jelaskan kondisi saat paket diterima / dibuka (minimal 10 karakter)">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="proof" class="block text-sm font-medium text-gray-700">
                            Bukti Foto / Video (`proof` — JPG, PNG, WEBP, MP4, MOV, maks 10 MB)
                        </label>
                        <input type="file" name="proof" id="proof" required
                               accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,image/*,video/*"
                               class="mt-1 block w-full text-sm text-gray-700">
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('customer.warranty-claims.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-xs font-semibold uppercase">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase hover:bg-gray-700">
                            Kirim Klaim
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>