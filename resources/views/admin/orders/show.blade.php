@php
    $statusMap = [
        'pending_verification' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
        'approved'             => ['label' => 'Disetujui', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
        'rejected'             => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-800 border-red-200'],
        'shipped'              => ['label' => 'Dikirim', 'class' => 'bg-blue-100 text-blue-800 border-blue-200'],
        'completed'            => ['label' => 'Selesai', 'class' => 'bg-gray-100 text-gray-800 border-gray-200'],
    ];
    $currentStatus = $statusMap[$order->status] ?? ['label' => ucfirst($order->status), 'class' => 'bg-gray-100 text-gray-800 border-gray-200'];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Detail Pesanan: {{ $order->invoice_number }}
                </h2>
                <span class="px-2.5 py-1 text-xs font-semibold rounded-full border {{ $currentStatus['class'] }}">
                    {{ $currentStatus['label'] }}
                </span>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Daftar Pesanan</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm border-b pb-4">
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-1">Informasi Pemesan & Tujuan</h4>
                        <p>Akun: <strong>{{ $order->user->name }}</strong> ({{ $order->user->email }})</p>
                        <p>Penerima: <strong>{{ $order->recipient_name }}</strong> ({{ $order->recipient_phone }})</p>
                        <p class="text-gray-600">{{ $order->delivery_address }}, {{ $order->city_area }}</p>
                        <p class="text-xs text-gray-500 mt-1">Kurir: {{ ucfirst(str_replace('_', ' ', $order->shipping_method)) }}</p>

                        @if ($order->customer_notes)
                            <div class="mt-3 p-2.5 rounded bg-gray-50 border text-xs text-gray-700">
                                <span class="font-semibold">Catatan Pemesan:</span> {{ $order->customer_notes }}
                            </div>
                        @endif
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

                {{-- Member 2: T2 Order Approval --}}
                <div class="border-t pt-5">
                    <h4 class="font-semibold text-gray-800 text-sm mb-2">Verifikasi & Persetujuan Pesanan (T2)</h4>

                    @if ($order->status === 'pending_verification')
                        <p class="text-xs text-gray-500 mb-4">
                            Pastikan bukti transfer sesuai dengan total tagihan sebelum menyetujui. Jika pesanan ditolak, stok seluruh item di atas akan otomatis dikembalikan ke katalog.
                        </p>

                        <div class="flex flex-wrap items-center gap-3">
                            <form method="POST" action="{{ route('admin.orders.approve', $order) }}"
                                  onsubmit="return confirm('Setujui pesanan {{ $order->invoice_number }}?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-emerald-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition">
                                    Setujui Pesanan
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.orders.reject', $order) }}"
                                  onsubmit="return confirm('Tolak pesanan {{ $order->invoice_number }}? Stok produk akan dikembalikan otomatis.');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition">
                                    Tolak & Kembalikan Stok
                                </button>
                            </form>
                        </div>
                    @elseif ($order->status === 'approved')
                        <div class="p-3 rounded-md bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
                            Pesanan ini telah <strong>disetujui</strong> dan siap diserahkan ke tim pengiriman.
                        </div>
                    @elseif ($order->status === 'rejected')
                        <div class="p-3 rounded-md bg-red-50 border border-red-200 text-xs text-red-800">
                            Pesanan ini telah <strong>ditolak</strong>. Seluruh stok item pesanan telah dikembalikan ke gudang.
                        </div>
                    @else
                        <div class="p-3 rounded-md bg-gray-50 border border-gray-200 text-xs text-gray-700">
                            Verifikasi selesai. Status pesanan saat ini: <strong>{{ $currentStatus['label'] }}</strong>.
                        </div>
                    @endif
                </div>

                {{-- Hook slot for Member 4 (T4 Courier Dispatch) --}}
            </div>
        </div>
    </div>
</x-app-layout>
