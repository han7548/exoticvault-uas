<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Rekapitulasi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($errors->any())
                <div class="p-4 bg-red-100 border border-red-300 text-red-800 rounded-md text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date"
                               value="{{ request('start_date') }}"
                               class="mt-1 rounded-md border-gray-300 shadow-sm text-sm">
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700">Tanggal Akhir</label>
                        <input type="date" name="end_date" id="end_date"
                               value="{{ request('end_date') }}"
                               class="mt-1 rounded-md border-gray-300 shadow-sm text-sm">
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase hover:bg-gray-700">
                            Filter Tanggal
                        </button>
                        <a href="{{ route('admin.reports.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-xs font-semibold uppercase">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-3">Rekap Pendapatan per Kategori</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Kategori</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Jumlah Transaksi</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Total Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($rekapPendapatanKategori as $row)
                                <tr>
                                    <td class="px-4 py-2 font-medium">{{ $row->nama_kategori }}</td>
                                    <td class="px-4 py-2">{{ $row->jumlah_transaksi }}</td>
                                    <td class="px-4 py-2">Rp {{ number_format((float) $row->total_pendapatan, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-4 text-center text-gray-500">Belum ada data kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-3">Produk / Satwa Terlaris</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Produk / Satwa</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Kategori</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Jumlah Order</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Total Terjual</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Total Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($produkSatwaTerlaris as $row)
                                <tr>
                                    <td class="px-4 py-2 font-medium">{{ $row->nama_produk_satwa }}</td>
                                    <td class="px-4 py-2">{{ $row->nama_kategori ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $row->jumlah_order }}</td>
                                    <td class="px-4 py-2">{{ $row->total_terjual }}</td>
                                    <td class="px-4 py-2">Rp {{ number_format((float) $row->total_nilai, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada data produk / satwa.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-800 mb-3">Total Belanja Restock per Supplier</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Supplier</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Jumlah Restock</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-600">Total Belanja</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($belanjaRestockSupplier as $row)
                                <tr>
                                    <td class="px-4 py-2 font-medium">{{ $row->nama_supplier }}</td>
                                    <td class="px-4 py-2">{{ $row->jumlah_restock }}</td>
                                    <td class="px-4 py-2">Rp {{ number_format((float) $row->total_belanja, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-4 text-center text-gray-500">Belum ada data supplier.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>