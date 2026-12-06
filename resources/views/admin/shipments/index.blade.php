<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Pengiriman Kurir (T4)
            </h2>
            <a href="{{ route('admin.shipments.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                + Tugaskan Kurir
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Order ID</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Kurir</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Kendaraan</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Catatan Penanganan</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Status Kirim</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($shipments as $shipment)
                                <tr>
                                    <td class="px-4 py-3 font-medium">#{{ $shipment->order_id }}</td>
                                    <td class="px-4 py-3">{{ $shipment->courier?->name ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $shipment->vehicle_type }}</td>
                                    <td class="px-4 py-3">{{ $shipment->handling_notes ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">
                                            {{ $shipment->delivery_status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.shipments.edit', $shipment) }}"
                                           class="text-indigo-600 hover:underline">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data pengiriman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $shipments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>