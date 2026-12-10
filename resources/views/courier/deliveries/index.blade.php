<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold leading-tight text-[#15261d]">
                Tugas Pengiriman Saya
            </h2>
            <p class="mt-0.5 text-xs text-[#55655c]">
                Daftar paket satwa dan perlengkapan yang ditugaskan untuk diantar
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="rounded-2xl border border-[#2eb85c]/30 bg-[#2eb85c]/10 px-5 py-3.5 text-sm font-medium text-[#1f5c3e]">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-[#e3e2d8] bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#efeee6] text-sm">
                        <thead class="bg-[#f8f7f2]">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-[#55655c]">Shipment ID</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-[#55655c]">Order ID</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-[#55655c]">Kendaraan</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-[#55655c]">Catatan Penanganan</th>
                                <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-[#55655c]">Status</th>
                                <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-[#55655c]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#efeee6] bg-white">
                            @if ($deliveries->isEmpty())
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-sm text-[#55655c]">
                                        Belum ada tugas pengiriman untuk akun kurir kamu.
                                    </td>
                                </tr>
                            @else
                                @foreach ($deliveries as $delivery)
                                    @php
                                        $badgeClass = match ($delivery->delivery_status) {
                                            'delivered' => 'bg-[#2eb85c]/15 text-[#3a8562]',
                                            'delivery_failed' => 'bg-red-100 text-red-700',
                                            default => 'bg-amber-100 text-amber-800',
                                        };
                                    @endphp
                                    <tr class="transition hover:bg-[#faf9f5]">
                                        <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#15261d]">#{{ $delivery->id }}</td>
                                        <td class="whitespace-nowrap px-5 py-4 text-[#55655c]">#{{ $delivery->order_id }}</td>
                                        <td class="whitespace-nowrap px-5 py-4 text-[#15261d]">{{ $delivery->vehicle_type }}</td>
                                        <td class="px-5 py-4 text-[#55655c]">{{ $delivery->handling_notes ?? '-' }}</td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $badgeClass }}">
                                                {{ $delivery->delivery_status }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-right">
                                            <a href="{{ route('courier.deliveries.show', $delivery) }}"
                                               class="inline-flex items-center rounded-full bg-[#3a8562] px-3.5 py-1.5 text-xs font-medium text-white transition hover:bg-[#317253]">
                                                Kelola Status
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

                @if ($deliveries->hasPages())
                    <div class="border-t border-[#efeee6] px-5 py-4">
                        {{ $deliveries->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
