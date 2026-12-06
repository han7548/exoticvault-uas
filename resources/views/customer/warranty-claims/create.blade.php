<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajukan Klaim Garansi DOA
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
                        <label for="order_id" class="block text-sm font-medium text-gray-700">
                            ID Pesanan (`order_id`)
                        </label>
                        <input type="number" name="order_id" id="order_id" value="{{ old('order_id', 1) }}" required min="1"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label for="reason" class="block text-sm font-medium text-gray-700">
                            Kronologi / Alasan Klaim DOA
                        </label>
                        <textarea name="reason" id="reason" rows="4" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                  placeholder="Jelaskan kondisi saat paket dibuka / diterima (minimal 10 karakter)">{{ old('reason') }}</textarea>
                    </div>

                    <div>
                        <label for="evidence" class="block text-sm font-medium text-gray-700">
                            Bukti Foto / Video (JPG, PNG, WEBP, MP4, MOV — maks 10 MB)
                        </label>
                        <input type="file" name="evidence" id="evidence" required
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