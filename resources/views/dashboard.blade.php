<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-bold text-xl text-[#15261d] leading-tight">
                Dashboard {{ $requestUser?->role?->label ?? (Auth::user()->role?->label ?? '') }}
            </h2>
            <span class="text-xs text-[#55655c]">Halo, {{ Auth::user()->name }}</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (Auth::user()->role?->name === 'admin')
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <a href="{{ route('admin.orders.index') }}"
                       class="rounded-2xl border border-[#e3e2d8] bg-white p-5 transition-colors hover:border-[#3a8562]">
                        <p class="text-xs font-medium uppercase tracking-wider text-[#55655c]">Perlu Verifikasi</p>
                        <p class="mt-2 text-3xl font-bold text-[#15261d]">{{ $stats['pending_orders'] ?? 0 }}</p>
                        <p class="mt-1 text-xs text-[#3a8562]">Pesanan menunggu cek →</p>
                    </a>

                    <a href="{{ route('admin.products.index') }}"
                       class="rounded-2xl border border-[#e3e2d8] bg-white p-5 transition-colors hover:border-[#3a8562]">
                        <p class="text-xs font-medium uppercase tracking-wider text-[#55655c]">Total Produk</p>
                        <p class="mt-2 text-3xl font-bold text-[#15261d]">{{ $stats['ready_products'] ?? 0 }}</p>
                        <p class="mt-1 text-xs text-[#3a8562]">Kelola katalog & stok →</p>
                    </a>

                    <a href="{{ route('admin.restocks.index') }}"
                       class="rounded-2xl border border-[#e3e2d8] bg-white p-5 transition-colors hover:border-[#3a8562]">
                        <p class="text-xs font-medium uppercase tracking-wider text-[#55655c]">Karantina / Restock</p>
                        <p class="mt-2 text-3xl font-bold text-[#15261d]">{{ $stats['quarantine_stocks'] ?? 0 }}</p>
                        <p class="mt-1 text-xs text-[#3a8562]">Pantau tahap karantina →</p>
                    </a>

                    <a href="{{ route('admin.warranty-claims.index') }}"
                       class="rounded-2xl border border-[#e3e2d8] bg-white p-5 transition-colors hover:border-[#3a8562]">
                        <p class="text-xs font-medium uppercase tracking-wider text-[#55655c]">Klaim Garansi</p>
                        <p class="mt-2 text-3xl font-bold text-[#15261d]">{{ $stats['open_claims'] ?? 0 }}</p>
                        <p class="mt-1 text-xs text-[#3a8562]">Cek klaim DOA →</p>
                    </a>
                </div>
            @elseif (Auth::user()->role?->name === 'courier')
                <div class="rounded-2xl border border-[#e3e2d8] bg-white p-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-[#55655c]">Pengiriman Aktif</p>
                        <p class="mt-1 text-3xl font-bold text-[#15261d]">{{ $stats['active_deliveries'] ?? 0 }}</p>
                    </div>
                    <a href="{{ route('courier.deliveries.index') }}"
                       class="inline-flex items-center rounded-full bg-[#3a8562] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#317253]">
                        Buka Tugas Pengiriman
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
