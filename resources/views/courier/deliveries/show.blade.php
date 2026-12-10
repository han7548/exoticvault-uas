<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold leading-tight text-[#15261d]">
                    Detail Pengiriman #{{ $shipment->id }}
                </h2>
                <p class="mt-0.5 text-xs text-[#55655c]">
                    Order #{{ $shipment->order_id }} — perbarui progres dan unggah bukti serah terima
                </p>
            </div>
            <a href="{{ route('courier.deliveries.index') }}"
               class="inline-flex items-center rounded-full border border-[#e3e2d8] bg-[#f8f7f2] px-4 py-2 text-xs font-medium text-[#15261d] transition hover:bg-[#efeee6]">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    @php
        $badgeClass = match ($shipment->delivery_status) {
            'delivered' => 'bg-[#2eb85c]/15 text-[#3a8562]',
            'delivery_failed' => 'bg-red-100 text-red-700',
            default => 'bg-amber-100 text-amber-800',
        };
    @endphp

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-[#e3e2d8] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between border-b border-[#efeee6] pb-4">
                    <h3 class="text-base font-semibold text-[#15261d]">Informasi Pengiriman</h3>
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $badgeClass }}">
                        {{ $shipment->delivery_status }}
                    </span>
                </div>

                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-[#55655c]">Order ID</dt>
                        <dd class="mt-1 font-medium text-[#15261d]">#{{ $shipment->order_id }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-[#55655c]">Jenis Kendaraan</dt>
                        <dd class="mt-1 font-medium text-[#15261d]">{{ $shipment->vehicle_type }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold uppercase tracking-wider text-[#55655c]">Catatan Penanganan</dt>
                        <dd class="mt-1 text-[#15261d]">{{ $shipment->handling_notes ?? '-' }}</dd>
                    </div>
                    @if ($shipment->recipient_received_by)
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-[#55655c]">Diterima Oleh</dt>
                            <dd class="mt-1 font-medium text-[#15261d]">{{ $shipment->recipient_received_by }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($shipment->delivery_proof_path)
                    <div class="mt-5 border-t border-[#efeee6] pt-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#55655c]">Bukti Pengiriman</p>
                        <a href="{{ asset('storage/' . $shipment->delivery_proof_path) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-2 inline-block">
                            <img src="{{ asset('storage/' . $shipment->delivery_proof_path) }}"
                                 alt="Bukti Pengiriman"
                                 style="max-width: 240px; max-height: 160px; object-fit: cover;"
                                 class="rounded-xl border border-[#e3e2d8] transition hover:opacity-90">
                        </a>
                        <p class="mt-1.5 text-xs text-[#55655c]">Klik gambar untuk melihat ukuran penuh di tab baru.</p>
                    </div>
                @endif
            </div>

            <div class="rounded-2xl border border-[#e3e2d8] bg-white p-6 shadow-sm">
                <h3 class="border-b border-[#efeee6] pb-4 text-base font-semibold text-[#15261d]">
                    Update Status Pengiriman
                </h3>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('courier.deliveries.update-status', $shipment) }}"
                      enctype="multipart/form-data"
                      class="mt-5 space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="delivery_status" class="block text-xs font-semibold uppercase tracking-wider text-[#55655c]">
                            Status Pengiriman
                        </label>
                        <select name="delivery_status" id="delivery_status" required
                                class="mt-1.5 block w-full rounded-xl border-[#e3e2d8] bg-[#fcfbf8] text-sm text-[#15261d] shadow-sm focus:border-[#3a8562] focus:ring-[#3a8562]">
                            @foreach (['picked_up', 'in_transit', 'delivered', 'delivery_failed'] as $status)
                                <option value="{{ $status }}" @selected(old('delivery_status', $shipment->delivery_status) === $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="recipient_received_by" class="block text-xs font-semibold uppercase tracking-wider text-[#55655c]">
                            Nama Penerima (opsional)
                        </label>
                        <input type="text" name="recipient_received_by" id="recipient_received_by"
                               value="{{ old('recipient_received_by', $shipment->recipient_received_by) }}"
                               class="mt-1.5 block w-full rounded-xl border-[#e3e2d8] bg-[#fcfbf8] text-sm text-[#15261d] shadow-sm focus:border-[#3a8562] focus:ring-[#3a8562]"
                               placeholder="Nama penerima di lokasi tujuan">
                    </div>

                    <div>
                        <label for="delivery_proof" class="block text-xs font-semibold uppercase tracking-wider text-[#55655c]">
                            Foto Bukti Serah Terima (JPG/PNG/WEBP, maks 2 MB)
                        </label>
                        <input type="file" name="delivery_proof" id="delivery_proof" accept="image/*"
                               class="mt-1.5 block w-full text-sm text-[#55655c] file:mr-3 file:rounded-full file:border-0 file:bg-[#2eb85c]/15 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#3a8562] hover:file:bg-[#2eb85c]/25">
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-[#efeee6] pt-4">
                        <a href="{{ route('courier.deliveries.index') }}"
                           class="inline-flex items-center rounded-full border border-[#e3e2d8] bg-[#f8f7f2] px-5 py-2.5 text-xs font-semibold text-[#15261d] transition hover:bg-[#efeee6]">
                            Kembali
                        </a>
                        <button type="submit"
                                class="inline-flex items-center rounded-full bg-[#3a8562] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#317253]">
                            Simpan Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
