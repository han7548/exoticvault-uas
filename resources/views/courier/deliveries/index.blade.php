<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tugas Pengiriman Saya (Kurir)
        </h2>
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
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Shipment ID</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Order ID</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Kendaraan</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Catatan Penanganan</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($deliveries as $delivery)
                                <tr>
                                    <td class="px-4 py-3 font-medium">#{{ $delivery->id }}</td>
                                    <td class="px-4 py-3">#{{ $delivery->order_id }}</td>
                                    <td class="px-4 py-3">{{ $delivery->vehicle_type }}</td>
                                    <td class="px-4 py-3">{{ $delivery->handling_notes ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded bg-amber-100 text-amber-800">
                                            {{ $delivery->delivery_status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('courier.deliveries.show', $delivery) }}"
                                           class="text-indigo-600 hover:underline">
                                            Kelola / Update Status
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada tugas pengiriman untuk akun kurir kamu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $deliveries->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>