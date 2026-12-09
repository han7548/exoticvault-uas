<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Pengiriman #{{ $shipment->id }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-2 text-sm">
                <p><strong>Order ID:</strong> #{{ $shipment->order_id }}</p>
                <p><strong>Jenis Kendaraan:</strong> {{ $shipment->vehicle_type }}</p>
                <p><strong>Catatan Penanganan:</strong> {{ $shipment->handling_notes ?? '-' }}</p>
                <p><strong>Status Saat Ini:</strong> {{ $shipment->delivery_status }}</p>
                @if ($shipment->recipient_received_by)
                    <p><strong>Diterima Oleh:</strong> {{ $shipment->recipient_received_by }}</p>
                @endif
                @if ($shipment->delivery_proof_path)
                    <div class="pt-2">
                        <p class="font-semibold mb-1">Bukti Pengiriman:</p>
                        <a href="{{ asset('storage/' . $shipment->delivery_proof_path) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-block">
                            <img src="{{ asset('storage/' . $shipment->delivery_proof_path) }}"
                                 alt="Bukti Pengiriman"
                                 style="max-width: 240px; max-height: 160px; object-fit: cover;"
                                 class="rounded border hover:opacity-90 transition">
                        </a>
                        <p class="text-xs text-gray-500 mt-1">Klik gambar untuk melihat ukuran penuh di tab baru.</p>
                    </div>
                @endif
            </div>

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
                      action="{{ route('courier.deliveries.update-status', $shipment) }}"
                      enctype="multipart/form-data"
                      class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="delivery_status" class="block text-sm font-medium text-gray-700">
                            Update Status Pengiriman
                        </label>
                        <select name="delivery_status" id="delivery_status" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @foreach (['picked_up', 'in_transit', 'delivered', 'delivery_failed'] as $status)
                                <option value="{{ $status }}" @selected(old('delivery_status', $shipment->delivery_status) === $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="recipient_received_by" class="block text-sm font-medium text-gray-700">
                            Nama Penerima (opsional)
                        </label>
                        <input type="text" name="recipient_received_by" id="recipient_received_by"
                               value="{{ old('recipient_received_by', $shipment->recipient_received_by) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                               placeholder="Nama penerima di lokasi tujuan">
                    </div>

                    <div>
                        <label for="delivery_proof" class="block text-sm font-medium text-gray-700">
                            Foto Bukti Serah Terima (JPG/PNG/WEBP, maks 2 MB)
                        </label>
                        <input type="file" name="delivery_proof" id="delivery_proof" accept="image/*"
                               class="mt-1 block w-full text-sm text-gray-700">
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('courier.deliveries.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-xs font-semibold uppercase">
                            Kembali
                        </a>
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase hover:bg-gray-700">
                            Simpan Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>