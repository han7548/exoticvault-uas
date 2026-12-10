<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold leading-tight text-[#15261d]">
                    Dashboard {{ Auth::user()->role?->label ?? 'Admin' }}
                </h2>
                <p class="mt-0.5 text-xs text-[#55655c]">Ringkasan operasional toko saat ini</p>
            </div>
            <span class="hidden sm:inline-flex items-center rounded-full border border-[#e3e2d8] bg-[#f8f7f2] px-3.5 py-1.5 text-xs font-medium text-[#55655c]">
                Halo, {{ Auth::user()->name }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (Auth::user()->role?->name === 'admin')
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <a href="{{ route('admin.orders.index') }}" class="rounded-2xl border border-[#e3e2d8] bg-white p-6 shadow-sm transition hover:border-[#3a8562] hover:shadow-md">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#55655c]">Perlu Verifikasi</p>
                        <p class="mt-3 text-3xl font-bold text-[#15261d]">{{ $stats['pending_orders'] ?? 0 }}</p>
                        <p class="mt-1 text-xs text-[#55655c]">Pesanan menunggu cek</p>
                    </a>

                    <a href="{{ route('admin.products.index') }}" class="rounded-2xl border border-[#e3e2d8] bg-white p-6 shadow-sm transition hover:border-[#3a8562] hover:shadow-md">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#55655c]">Total Produk</p>
                        <p class="mt-3 text-3xl font-bold text-[#15261d]">{{ $stats['ready_products'] ?? 0 }}</p>
                        <p class="mt-1 text-xs text-[#55655c]">Item terdaftar di katalog</p>
                    </a>

                    <a href="{{ route('admin.restocks.index') }}" class="rounded-2xl border border-[#e3e2d8] bg-white p-6 shadow-sm transition hover:border-[#3a8562] hover:shadow-md">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#55655c]">Karantina / Restock</p>
                        <p class="mt-3 text-3xl font-bold text-[#15261d]">{{ $stats['quarantine_stocks'] ?? 0 }}</p>
                        <p class="mt-1 text-xs text-[#55655c]">Dalam tahap karantina</p>
                    </a>

                    <a href="{{ route('admin.warranty-claims.index') }}" class="rounded-2xl border border-[#e3e2d8] bg-white p-6 shadow-sm transition hover:border-[#3a8562] hover:shadow-md">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#55655c]">Klaim Garansi</p>
                        <p class="mt-3 text-3xl font-bold text-[#15261d]">{{ $stats['open_claims'] ?? 0 }}</p>
                        <p class="mt-1 text-xs text-[#55655c]">Pengajuan DOA aktif</p>
                    </a>
                </div>
            @elseif (Auth::user()->role?->name === 'courier')
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#e3e2d8] bg-white p-6 shadow-sm">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#55655c]">Pengiriman Aktif</p>
                        <p class="mt-2 text-3xl font-bold text-[#15261d]">{{ $stats['active_deliveries'] ?? 0 }}</p>
                        <p class="mt-1 text-xs text-[#55655c]">Paket yang sedang ditugaskan</p>
                    </div>
                    <a href="{{ route('courier.deliveries.index') }}" class="inline-flex items-center rounded-full bg-[#3a8562] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#317253]">
                        Buka Tugas Pengiriman
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
