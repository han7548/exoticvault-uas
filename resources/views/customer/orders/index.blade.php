<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Pesanan Saya (T1)
                </h2>
                <p class="text-sm text-gray-500">Pantau status verifikasi pembayaran dan pengiriman satwa Anda.</p>
            </div>
            <a href="{{ route('customer.orders.create') }}"
               class="inline-flex items-center px-4 py-2 bg-emerald-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-800">
                + Buat Pesanan Baru
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 text-left">No. Invoice</th>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-left">Item Dipesan</th>
                                <th class="px-4 py-3 text-right">Total</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($orders as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-mono font-semibold text-gray-900">{{ $order->invoice_number }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $order->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-4 py-3 text-gray-700">
                                        @foreach ($order->items as $item)
                                            <div>{{ $item->product->name }} &times; {{ $item->qty }}</div>
                                        @endforeach
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-gray-900">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @php
                                            $badge = match($order->status) {
                                                'pending_verification' => 'bg-amber-100 text-amber-800',
                                                'approved' => 'bg-blue-100 text-blue-800',
                                                'rejected' => 'bg-red-100 text-red-800',
                                                'shipped' => 'bg-purple-100 text-purple-800',
                                                'completed' => 'bg-emerald-100 text-emerald-800',
                                            };
                                        @endphp
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('customer.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                            Detail Invoice
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                        Belum ada pesanan. Klik <strong>+ Buat Pesanan Baru</strong> untuk mulai belanja.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-gray-200">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
