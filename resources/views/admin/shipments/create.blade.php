<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Jadwal Pengiriman & Tugaskan Kurir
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

                <form method="POST" action="{{ route('admin.shipments.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="order_id" class="block text-sm font-medium text-gray-700">
                            Pesanan (`order_id`)
                        </label>
                        @if ($approvedOrders->isNotEmpty())
                            <select name="order_id" id="order_id" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Pilih Pesanan Approved --</option>
                                @foreach ($approvedOrders as $order)
                                    <option value="{{ $order->id }}" @selected(old('order_id') == $order->id)>
                                        Order #{{ $order->id }} ({{ $order->invoice_number ?? 'Tanpa Invoice' }})
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input type="number" name="order_id" id="order_id" value="{{ old('order_id', 1) }}" required min="1"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                   placeholder="Masukkan ID Order (misal: 1)">
                            <p class="text-xs text-gray-500 mt-1">
                                Tabel `orders` belum tersedia atau belum ada order `approved`; kamu bisa menguji dengan angka ID order terlebih dahulu.
                            </p>
                        @endif
                    </div>

                    <div>
                        <label for="courier_id" class="block text-sm font-medium text-gray-700">
                            Pilih Kurir
                        </label>
                        <select name="courier_id" id="courier_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">-- Pilih Kurir --</option>
                            @foreach ($couriers as $courier)
                                <option value="{{ $courier->id }}" @selected(old('courier_id') == $courier->id)>
                                    {{ $courier->name }} ({{ $courier->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="vehicle_type" class="block text-sm font-medium text-gray-700">
                            Jenis Kendaraan / Penanganan
                        </label>
                        <select name="vehicle_type" id="vehicle_type" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="motor_box" @selected(old('vehicle_type') === 'motor_box')>motor_box</option>
                            <option value="mobil_ac" @selected(old('vehicle_type') === 'mobil_ac')>mobil_ac</option>
                        </select>
                    </div>

                    <div>
                        <label for="handling_notes" class="block text-sm font-medium text-gray-700">
                            Catatan Penanganan Satwa / Perlengkapan
                        </label>
                        <textarea name="handling_notes" id="handling_notes" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                  placeholder="Contoh: Double oksigen + heat pack, jangan terkena sinar matahari langsung">{{ old('handling_notes') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('admin.shipments.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-xs font-semibold uppercase">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase hover:bg-gray-700">
                            Simpan Pengiriman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>