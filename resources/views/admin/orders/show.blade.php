<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Pesanan: {{ $order->invoice_number }}
            </h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Daftar Pesanan</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm border-b pb-4">
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-1">Informasi Pemesan & Tujuan</h4>
                        <p>Akun: <strong>{{ $order->user->name }}</strong> ({{ $order->user->email }})</p>
                        <p>Penerima: <strong>{{ $order->recipient_name }}</strong> ({{ $order->recipient_phone }})</p>
                        <p class="text-gray-600">{{ $order->delivery_address }}, {{ $order->city_area }}</p>
                        <p class="text-xs text-gray-500 mt-1">Kurir: {{ ucfirst(str_replace('_', ' ', $order->shipping_method)) }}</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-1">Bukti Transfer</h4>
                        <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank">
                            <img src="{{ asset('storage/' . $order->payment_proof_path) }}" alt="Bukti Transfer" class="h-36 rounded border object-cover">
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-semibold text-gray-700 mb-2 text-sm">Item Pesanan</h4>
                    <table class="min-w-full divide-y divide-gray-200 text-sm border">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                            <tr>
                                <th class="px-4 py-2 text-left">Produk</th>
                                <th class="px-4 py-2 text-right">Harga</th>
                                <th class="px-4 py-2 text-center">Qty</th>
                                <th class="px-4 py-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-4 py-2">{{ $item->product->name }} ({{ $item->product->sku }})</td>
                                    <td class="px-4 py-2 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 text-center">{{ $item->qty }}</td>
                                    <td class="px-4 py-2 text-right font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 font-bold">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right">Total</td>
                                <td class="px-4 py-3 text-right text-emerald-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Hook slot for Member 2 (T2 Order Approval) and Member 4 (T4 Courier Dispatch) --}}
            </div>
        </div>
    </div>
</x-app-layout>
