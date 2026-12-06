<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Resolusi Klaim Garansi #{{ $warrantyClaim->id }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-2 text-sm">
                <p><strong>Customer:</strong> {{ $warrantyClaim->customer?->name ?? '-' }} ({{ $warrantyClaim->customer?->email ?? '-' }})</p>
                <p><strong>Order ID:</strong> #{{ $warrantyClaim->order_id }}</p>
                <p><strong>Status Saat Ini:</strong> {{ $warrantyClaim->status }}</p>
                <p><strong>Alasan Klaim:</strong> {{ $warrantyClaim->reason }}</p>
                @if ($warrantyClaim->resolver)
                    <p><strong>Diproses Oleh:</strong> {{ $warrantyClaim->resolver->name }}</p>
                @endif

                <div class="pt-2">
                    <p class="font-semibold mb-1">Bukti Lampiran:</p>
                    @if (\Illuminate\Support\Str::endsWith(strtolower($warrantyClaim->evidence_path), ['.mp4', '.mov']))
                        <video controls class="max-h-72 rounded border">
                            <source src="{{ asset('storage/' . $warrantyClaim->evidence_path) }}">
                        </video>
                    @else
                        <img src="{{ asset('storage/' . $warrantyClaim->evidence_path) }}"
                             alt="Bukti Klaim Garansi"
                             class="max-h-72 rounded border">
                    @endif
                </div>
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
                        <label for="status" class="block text-sm font-medium text-gray-700">
                            Keputusan Klaim
                        </label>
                        <select name="status" id="status" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="approved" @selected(old('status', $warrantyClaim->status) === 'approved')>approved</option>
                            <option value="rejected" @selected(old('status', $warrantyClaim->status) === 'rejected')>rejected</option>
                        </select>
                    </div>

                    <div>
                        <label for="resolution_notes" class="block text-sm font-medium text-gray-700">
                            Catatan Resolusi Admin
                        </label>
                        <textarea name="resolution_notes" id="resolution_notes" rows="3" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                  placeholder="Tulis alasan persetujuan atau penolakan klaim">{{ old('resolution_notes', $warrantyClaim->resolution_notes) }}</textarea>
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