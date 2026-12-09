<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Klaim Garansi DOA Saya (T5)
            </h2>
            <a href="{{ route('customer.warranty-claims.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                + Ajukan Klaim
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
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Klaim ID</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Order Item ID</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Jenis Masalah</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Deskripsi</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Status Klaim</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Respons Admin</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($claims as $claim)
                                <tr>
                                    <td class="px-4 py-3 font-medium">#{{ $claim->id }}</td>
                                    <td class="px-4 py-3">#{{ $claim->order_item_id }}</td>
                                    <td class="px-4 py-3">{{ $claim->issue_type }}</td>
                                    <td class="px-4 py-3">{{ \Illuminate\Support\Str::limit($claim->description, 60) }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">
                                            {{ $claim->claim_status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $claim->admin_response ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('customer.warranty-claims.show', $claim) }}"
                                           class="text-indigo-600 hover:underline">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada klaim garansi yang diajukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $claims->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>