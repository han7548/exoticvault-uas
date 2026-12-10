<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Review Klaim Garansi #{{ $warrantyClaim->id }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-2 text-sm">
                <p><strong>Customer:</strong> {{ $warrantyClaim->user?->name ?? '-' }} ({{ $warrantyClaim->user?->email ?? '-' }})</p>
                <p><strong>Order Item ID:</strong> #{{ $warrantyClaim->order_item_id }}</p>
                <p><strong>Jenis Masalah:</strong> {{ $warrantyClaim->issue_type }}</p>
                <p><strong>Status Klaim Saat Ini:</strong> {{ $warrantyClaim->claim_status }}</p>
                <p><strong>Deskripsi:</strong> {{ $warrantyClaim->description }}</p>
                @if ($warrantyClaim->reviewer)
                    <p><strong>Direview Oleh:</strong> {{ $warrantyClaim->reviewer->name }}</p>
                @endif

                <div class="pt-2">
                    <p class="font-semibold mb-2">Bukti Lampiran:</p>
                    @if (\Illuminate\Support\Str::endsWith(strtolower($warrantyClaim->proof_path), ['.mp4', '.mov']))
                        <video controls class="w-full max-w-sm max-h-48 rounded-md border bg-black">
                            <source src="{{ asset('storage/' . $warrantyClaim->proof_path) }}">
                        </video>
                    @else
                        <a href="{{ asset('storage/' . $warrantyClaim->proof_path) }}" target="_blank" rel="noopener noreferrer" class="inline-block">
                            <img src="{{ asset('storage/' . $warrantyClaim->proof_path) }}"
                                alt="Bukti Klaim Garansi"
                                class="w-full max-w-xs max-h-48 object-cover rounded-md border hover:opacity-90 transition">
                        </a>
                        <p class="text-xs text-gray-500 mt-1">Klik gambar untuk melihat ukuran penuh di tab baru.</p>
                    @endif
                </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-800 rounded-md text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('admin.warranty-claims.resolve', $warrantyClaim) }}"
                      class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="claim_status" class="block text-sm font-medium text-gray-700">
                            Keputusan Klaim (`claim_status`)
                        </label>
                        <select name="claim_status" id="claim_status" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="approved_refund" @selected(old('claim_status', $warrantyClaim->claim_status) === 'approved_refund')>approved_refund</option>
                            <option value="replacement_sent" @selected(old('claim_status', $warrantyClaim->claim_status) === 'replacement_sent')>replacement_sent</option>
                            <option value="rejected" @selected(old('claim_status', $warrantyClaim->claim_status) === 'rejected')>rejected</option>
                        </select>
                    </div>

                    <div>
                        <label for="admin_response" class="block text-sm font-medium text-gray-700">
                            Respons / Catatan Admin (`admin_response`)
                        </label>
                        <textarea name="admin_response" id="admin_response" rows="3" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                  placeholder="Tulis alasan keputusan klaim">{{ old('admin_response', $warrantyClaim->admin_response) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('admin.warranty-claims.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-xs font-semibold uppercase">
                            Kembali
                        </a>
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-md text-xs font-semibold uppercase hover:bg-gray-700">
                            Simpan Keputusan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>