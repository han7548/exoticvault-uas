<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Master Data: Breeder / Supplier (M3)
                </h2>
                <p class="text-sm text-gray-500">Kelola pemasok satwa, pakan, dan perlengkapan kandang.</p>
            </div>
            <a href="{{ route('admin.suppliers.create') }}"
               class="inline-flex items-center px-4 py-2 bg-emerald-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-800 transition">
                + Tambah Supplier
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

            @if (session('error'))
                <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                <form method="GET" action="{{ route('admin.suppliers.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama, kontak, kota, atau spesialisasi..."
                           class="md:col-span-3 rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600 text-sm">

                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                            Cari
                        </button>
                        <a href="{{ route('admin.suppliers.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-xs font-semibold uppercase rounded-md hover:bg-gray-300 flex items-center">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 text-left">Breeder / Supplier</th>
                                <th class="px-4 py-3 text-left">Kontak</th>
                                <th class="px-4 py-3 text-left">Kota</th>
                                <th class="px-4 py-3 text-left">Spesialisasi</th>
                                <th class="px-4 py-3 text-center">Produk</th>
                                <th class="px-4 py-3 text-center">Restock</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($suppliers as $supplier)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-gray-900">{{ $supplier->name }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700">
                                        <div>{{ $supplier->contact_person }}</div>
                                        <div class="text-xs text-gray-500">{{ $supplier->phone }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $supplier->city }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $supplier->specialty ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center font-semibold">{{ $supplier->products_count }}</td>
                                    <td class="px-4 py-3 text-center font-semibold">{{ $supplier->restocks_count }}</td>
                                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.suppliers.show', $supplier) }}" class="text-gray-600 hover:text-gray-900 font-medium">Detail</a>
                                        <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>
                                        <form action="{{ route('admin.suppliers.destroy', $supplier) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus {{ $supplier->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        Belum ada data breeder / supplier yang sesuai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-gray-200">
                    {{ $suppliers->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
