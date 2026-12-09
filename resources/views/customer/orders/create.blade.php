<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Buat Pesanan Baru (Checkout Multi-Item)
                </h2>
                <p class="text-sm text-gray-500">Pilih satwa atau perlengkapan, isi alamat pengiriman, dan unggah bukti transfer.</p>
            </div>
            <a href="{{ route('customer.orders.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Riwayat Pesanan</a>
        </div>
    </x-slot>

    @php
        $productCatalog = $products->map(fn($p) => [
            'id' => $p->id,
            'label' => "{$p->sku} - {$p->name}" . ($p->species_morph ? " ({$p->species_morph})" : '') . " | Stok: {$p->stock}",
            'price' => (float) $p->price,
            'stock' => (int) $p->stock,
            'is_live' => (bool) $p->is_live_animal,
        ])->values();
    @endphp

    <div class="py-8" x-data="checkoutForm({{ Js::from($productCatalog) }}, {{ Js::from(old('items', [['product_id' => '', 'qty' => 1]])) }})">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('customer.orders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Detail Items (Header-Detail) -->
                <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
                    <div class="flex items-center justify-between border-b pb-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">1. Daftar Satwa / Produk yang Dipesan</h3>
                            <p class="text-xs text-gray-500">Anda dapat memesan beberapa jenis item sekaligus dalam 1 transaksi.</p>
                        </div>
                        <button type="button" @click="addRow()"
                                class="px-3 py-1.5 bg-emerald-700 text-white text-xs font-semibold uppercase rounded-md hover:bg-emerald-800">
                            + Tambah Baris Item
                        </button>
                    </div>

                    @error('items')
                        <p class="text-red-600 text-xs">{{ $message }}</p>
                    @enderror

                    <div class="space-y-3">
                        <template x-for="(row, index) in rows" :key="index">
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start p-3 bg-gray-50 rounded-lg border">
                                <div class="md:col-span-6">
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Pilih Satwa / Produk *</label>
                                    <select :name="`items[${index}][product_id]`" x-model="row.product_id"
                                            class="block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-emerald-600 focus:ring-emerald-600">
                                        <option value="">-- Pilih Item --</option>
                                        <template x-for="prod in catalog" :key="prod.id">
                                            <option :value="prod.id" x-text="prod.label" :selected="String(row.product_id) === String(prod.id)"></option>
                                        </template>
                                    </select>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Jumlah *</label>
                                    <input type="number" min="1" :max="getMaxStock(row.product_id)"
                                           :name="`items[${index}][qty]`" x-model.number="row.qty"
                                           class="block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-emerald-600 focus:ring-emerald-600">
                                </div>

                                <div class="md:col-span-3">
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Subtotal</label>
                                    <div class="py-2 px-3 bg-white border rounded-md text-sm font-semibold text-gray-800"
                                         x-text="formatRupiah(getSubtotal(row))">
                                    </div>
                                </div>

                                <div class="md:col-span-1 flex md:justify-end md:pt-6">
                                    <button type="button" @click="removeRow(index)" x-show="rows.length > 1"
                                            class="text-red-600 hover:text-red-800 text-xs font-semibold">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    @if ($errors->any())
                        <div class="p-3 bg-red-50 border border-red-200 rounded-md text-xs text-red-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <div>&bull; {{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <div class="flex justify-end pt-3 border-t">
                        <div class="text-right">
                            <span class="text-xs uppercase text-gray-500 block">Total Pembayaran</span>
                            <span class="text-2xl font-bold text-emerald-700" x-text="formatRupiah(grandTotal())"></span>
                        </div>
                    </div>
                </div>

                <!-- Shipping & Payment Proof -->
                <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800 border-b pb-3">2. Informasi Pengiriman & Bukti Transfer</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Penerima *</label>
                            <input type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">No. WhatsApp / Telepon *</label>
                            <input type="text" name="recipient_phone" value="{{ old('recipient_phone') }}" placeholder="0812xxxxxxxx"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Area / Kota Tujuan *</label>
                            <input type="text" name="city_area" value="{{ old('city_area') }}" placeholder="Contoh: Surabaya Timur / Sidoarjo"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Metode Pengiriman *</label>
                            <select name="shipping_method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="instant_courier" @selected(old('shipping_method') === 'instant_courier')>Kurir Instan Dalam Kota (Wajib Satwa Hidup)</option>
                                <option value="overnight_ons" @selected(old('shipping_method') === 'overnight_ons')>Overnight / Express 1 Hari Sampai</option>
                                <option value="store_pickup" @selected(old('shipping_method') === 'store_pickup')>Ambil Langsung di Toko (Store Pickup)</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Alamat Lengkap Jalan / Patokan *</label>
                            <textarea name="delivery_address" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW, patokan..."
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-emerald-600 focus:ring-emerald-600">{{ old('delivery_address') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Unggah Bukti Transfer (JPG/PNG, maks 2MB) *</label>
                            <input type="file" name="payment_proof" accept="image/*"
                                   class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                            <p class="text-xs text-gray-400 mt-1">Transfer ke BCA 8290-1122-33 a.n. ExoticVault Indonesia.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Catatan Tambahan (Opsional)</label>
                            <input type="text" name="customer_notes" value="{{ old('customer_notes') }}" placeholder="Contoh: Kirim sore di atas jam 4"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        </div>
                    </div>

                    <div class="pt-4 border-t flex justify-end gap-3">
                        <a href="{{ route('customer.orders.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-xs font-semibold uppercase hover:bg-gray-300">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-2.5 bg-emerald-700 text-white rounded-md text-xs font-semibold uppercase hover:bg-emerald-800">
                            Konfirmasi & Buat Pesanan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function checkoutForm(catalog, initialRows) {
            return {
                catalog,
                rows: initialRows.length ? initialRows : [{ product_id: '', qty: 1 }],
                addRow() {
                    this.rows.push({ product_id: '', qty: 1 });
                },
                removeRow(index) {
                    this.rows.splice(index, 1);
                },
                findProduct(id) {
                    return this.catalog.find(p => String(p.id) === String(id));
                },
                getMaxStock(id) {
                    const p = this.findProduct(id);
                    return p ? p.stock : 99;
                },
                getSubtotal(row) {
                    const p = this.findProduct(row.product_id);
                    if (!p || !row.qty) return 0;
                    return p.price * Number(row.qty);
                },
                grandTotal() {
                    return this.rows.reduce((sum, row) => sum + this.getSubtotal(row), 0);
                },
                formatRupiah(amount) {
                    return 'Rp ' + Number(amount).toLocaleString('id-ID');
                }
            }
        }
    </script>
</x-app-layout>
