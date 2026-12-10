<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Klaim Garansi #{{ $warrantyClaim->id }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-3 text-sm">
                <p><strong>Order Item ID:</strong> #{{ $warrantyClaim->order_item_id }}</p>
                <p><strong>Jenis Masalah:</strong> {{ $warrantyClaim->issue_type }}</p>
                <p><strong>Status Klaim:</strong> {{ $warrantyClaim->claim_status }}</p>
                <p><strong>Deskripsi:</strong> {{ $warrantyClaim->description }}</p>
                <p><strong>Respons Admin:</strong> {{ $warrantyClaim->admin_response ?? 'Menunggu tinjauan' }}</p>
                @if ($warrantyClaim->resolved_at)
                    <p><strong>Diproses Pada:</strong> {{ $warrantyClaim->resolved_at->format('d M Y H:i') }}</p>
                @endif

                <div class="pt-2">
                    <p class="font-semibold mb-1">Bukti Lampiran:</p>
                    @if (\Illuminate\Support\Str::endsWith(strtolower($warrantyClaim->proof_path), ['.mp4', '.mov']))
                        <video controls class="max-h-72 rounded border">
                            <source src="{{ asset('storage/' . $warrantyClaim->proof_path) }}">
                        </video>
                    @else
                        <img src="{{ asset('storage/' . $warrantyClaim->proof_path) }}"
                             alt="Bukti Klaim Garansi"
                             class="max-h-72 rounded border">
                    @endif
                </div>

                <div class="pt-4">
                    <a href="{{ route('customer.warranty-claims.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-xs font-semibold uppercase">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>