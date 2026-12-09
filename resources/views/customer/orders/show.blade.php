<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Invoice: {{ $order->invoice_number }}
            </h2>
            <a href="{{ route('customer.orders.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Kembali ke Pesanan Saya</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-6">
                <div class="flex flex-col sm:flex-row sm:justify-between border-b pb-4 gap-4">
                    <div>
                        <div class="text-xs text-gray-500">Nomor Invoice</div>
                        <div class="text-lg font-mono font-bold text-gray-900">{{ $order->invoice_number }}</div>
                        <div class="text-xs text-gray-500 mt-1">Waktu Checkout: {{ $order->created_at->format('d M Y, H:i') }} WIB</div>
                    </div>
                    <div class="sm:text-right">
                        <div class="text-xs text-gray-500 mb-1">Status Pesanan</div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-1">Data Penerima & Pengiriman</h4>
                        <p class="text-gray-800 font-medium">{{ $order->recipient_name }} ({{ $order->recipient_phone }})</p>
                        <p class="text-gray-600">{{ $order->delivery_address }}, {{ $order->city_area }}</p>
                        <p class="text-xs text-gray-500 mt-1">Metode: <strong>{{ ucfirst(str_replace('_', ' ', $order->shipping_method)) }}</strong></p>
                        @if ($order->customer_notes)
                            <p class="text-xs text-gray-500 mt-1">Catatan: {{ $order->customer_notes }}</p>
                        @endif
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-700 mb-1">Bukti Transfer Pembayaran</h4>
                        <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank" class="inline-block">
                            <img src="{{ asset('storage/' . $order->payment_proof_path) }}" alt="Bukti Transfer" class="h-32 rounded border object-cover">
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-semibold text-gray-700 mb-2 text-sm">Rincian Item Pesanan</h4>
                    <table class="min-w-full divide-y divide-gray-200 text-sm border">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="px-4 py-2 text-left">Produk / Satwa</th>
                                <th class="px-4 py-2 text-right">Harga Satuan</th>
                                <th class="px-4 py-2 text-center">Qty</th>
                                <th class="px-4 py-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-4 py-2">
                                        <div class="font-medium text-gray-900">{{ $item->product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->product->sku }} &bull; {{ $item->product->category->name }}</div>
                                    </td>
                                    <td class="px-4 py-2 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 text-center">{{ $item->qty }}</td>
                                    <td class="px-4 py-2 text-right font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 font-bold">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right">Total Pembayaran</td>
                                <td class="px-4 py-3 text-right text-emerald-700 text-base">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
