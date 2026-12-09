# ExoticVault

**Toko online satwa eksotis & ikan predator, dari katalog sampai garansi DOA**

ExoticVault itu aplikasi web buat toko satwa eksotis dan ikan predator
Isinya mulai dari katalog leopard gecko, ball python, channa, peacock bass, enclosure, sampai pakan
Karena barangnya kebanyakan makhluk hidup, alurnya bukan cuma pilih barang lalu bayar
Ada cek kesiapan dan karantina, pengemasan khusus, kurir yang paham handling satwa, dan garansi kalau hewan mati saat tiba (DOA)

Semua peran, admin, customer, dan kurir, pakai satu aplikasi yang sama
Admin ngurus data master dan transaksi, customer belanja dan klaim garansi, kurir nganter pesanan
Hak akses tiap peran dijaga di sisi server, jadi bukan cuma menu yang disembunyiin

## Daftar Isi

1. [Apa Itu ExoticVault](#1-apa-itu-exoticvault)
2. [Peran Pengguna](#2-peran-pengguna)
3. [Alur Bisnis](#3-alur-bisnis)
4. [Teknologi](#4-teknologi)
5. [Modul Aplikasi](#5-modul-aplikasi)
6. [Matriks Hak Akses (Lampiran A)](#6-matriks-hak-akses-lampiran-a)
7. [ERD](#7-erd)
8. [Pembagian Tugas (Lampiran B)](#8-pembagian-tugas-lampiran-b)
9. [Bagian Kode yang Penting](#9-bagian-kode-yang-penting)
10. [Instalasi dengan Docker](#10-instalasi-dengan-docker)
11. [Instalasi Tanpa Docker](#11-instalasi-tanpa-docker)
12. [Akun Seeder](#12-akun-seeder)
13. [Pengujian](#13-pengujian)
14. [Alur Git Tim](#14-alur-git-tim)

## 1. Apa Itu ExoticVault

Toko satwa eksotis punya masalah yang nggak dialami toko biasa
Stoknya hidup, jadi harus dicek kesehatannya dan kadang dikarantina dulu
Pengirimannya butuh perlakuan khusus, reptil dikemas pakai *heat pack*, ikan predator dikirim pakai oksigen
Kalau ada yang mati di jalan, customer butuh prosedur klaim yang jelas

ExoticVault ngerangkum semua itu jadi satu alur

- Katalog publik isinya produk dan satwa, lengkap dengan kategori, harga, stok, dan status ketersediaan
- Checkout multi-item bikin customer bisa beli beberapa barang sekaligus dalam satu pesanan, lalu upload bukti transfer
- Verifikasi admin ngecek bukti bayar dan kesiapan satwa sebelum pesanan disetujui atau ditolak
- Restock supplier nyatet barang masuk dari breeder, sekaligus nambah stok produk otomatis
- Pengiriman kurir nyambungin pesanan yang udah disetujui sama kurir yang bertugas
- Klaim garansi DOA ngasih customer jalur buat laporin satwa yang mati atau rusak saat tiba
- Laporan rekap ngerangkum penjualan, pengiriman, dan belanja restock

Data master dan transaksi disimpan di PostgreSQL lewat migration Laravel
Relasi antar tabel dijaga pakai foreign key, dan operasi yang ngubah stok dibungkus `DB::transaction()` biar datanya tetap konsisten

## 2. Peran Pengguna

| Peran | Bisa ngapain |
| --- | --- |
| Guest | Lihat katalog publik, cari dan filter kategori, buka detail produk, baca kebijakan toko, lalu daftar akun |
| Admin / Store Keeper | Kelola data master, verifikasi pembayaran, catat restock, tugasin kurir, dan selesaiin klaim garansi |
| Customer | Checkout beberapa item sekaligus, upload bukti transfer, lacak pengiriman, dan ajukan klaim DOA |
| Courier / Kurir | Lihat tugas antar miliknya, baca catatan penanganan satwa, dan update status pengiriman |

Role disimpan di tabel `roles` dan dihubungin ke `users` lewat `role_id`
Pengecekan role dilakukan middleware, bukan cuma nyembunyiin tombol di tampilan

## 3. Alur Bisnis

1. **Guest** buka katalog publik, cari atau filter kategori, lalu daftar akun sebagai `customer`
2. **Customer** checkout beberapa item sekaligus, isi alamat kirim dan nomor telepon, lalu upload bukti transfer
   Stok produk langsung berkurang buat nahan barang
3. **Admin** cek bukti bayar dan kesiapan satwa, lalu pilih **Approve** atau **Reject**
   Kalau ditolak, stok dikembalikan
4. Kalau stok menipis, **Admin** nyatet barang masuk dari breeder atau supplier
   Stok produk otomatis nambah, dan status `out_of_stock` berubah jadi `available` kalau stoknya udah ada
5. Pesanan yang udah `approved` dikemas sesuai jenis barang, kantong oksigen buat ikan, *heat pack* buat reptil, lalu ditugasin ke **Kurir**
6. **Kurir** lihat daftar tugas antar miliknya dan ngubah status pengiriman dari `picked_up` ke `in_transit` lalu `delivered`
7. Kalau satwa mati atau rusak saat tiba (DOA), **Customer** ajukan klaim pakai bukti foto atau video unboxing, lalu **Admin** mutusin hasil klaimnya

## 4. Teknologi

| Bagian | Teknologi |
| --- | --- |
| Framework | Laravel 13.x (PHP >= 8.3) |
| Database | PostgreSQL 16 |
| Tampilan | Blade + Tailwind CSS |
| Web server | NGINX (di dalam Docker) |
| Container | Docker + Docker Compose |
| Testing | PHPUnit 12 |
| Version control | Git & GitHub |

## 5. Modul Aplikasi

| Kode | Modul | Isi | PIC |
| --- | --- | --- | --- |
| M1 | Products | Katalog satwa dan perlengkapan, SKU, harga, stok, status, foto, relasi ke kategori dan supplier | Anggota 1 |
| M2 | Categories | Pengelompokan produk, slug, dan penanda perlunya pengiriman khusus | Anggota 2 |
| M3 | Suppliers | Data breeder/supplier, kontak, telepon, kota, dan spesialisasi | Anggota 3 |
| T1 | Order Checkout | Header `orders` dan detail `order_items`, checkout multi-item, serta pengurangan stok otomatis | Anggota 1 |
| T2 | Order Verification | Verifikasi pembayaran oleh admin, kalau ditolak stok dikembalikan | Anggota 2 |
| T3 | Supplier Restock | Pencatatan barang masuk dari supplier dan penambahan stok produk otomatis | Anggota 3 |
| T4 | Courier Dispatch | Penugasan kurir, catatan handling, dan update status pengiriman | Anggota 4 |
| T5 | Warranty Claims | Klaim DOA atau kerusakan dari customer dan penyelesaian oleh admin | Anggota 4 |
| Report | Query Builder Recap | Rekap penjualan, pengiriman, dan belanja restock pakai `DB::table()` dengan `join`, `groupBy`, `SUM`, dan `COUNT` | Anggota 4 |

## 6. Matriks Hak Akses (Lampiran A)

Keterangan: **C** = Create, **R** = Read, **U** = Update, **D** = Delete, **-** = nggak punya akses (403 atau dilempar ke halaman login)

| Fitur / Modul | Guest | Customer | Courier | Admin |
| --- | --- | --- | --- | --- |
| M1 Products | R | R | - | CRUD |
| M2 Categories | R | R | - | CRUD |
| M3 Suppliers | - | - | - | CRUD |
| T1 Orders + Order Items | - | CR (milik sendiri) | R (yang ditugaskan) | R (semua) |
| T2 Order Verification | - | R (milik sendiri) | - | CRU |
| T3 Supplier Restocks | - | - | - | CR |
| T4 Shipments | - | R (milik sendiri) | RU (yang ditugaskan) | CRU |
| T5 Warranty Claims | - | CR (milik sendiri) | - | RU |
| Query Builder Recap Report | - | - | - | R |

Yang jaga aturan ini di sisi server

- Route admin pakai `middleware('role:admin')`, customer `role:customer`, dan courier `role:courier`
- Kalau udah login tapi salah peran, middleware balikin **HTTP 403**
- Data milik orang lain juga dicek, misalnya `abort_if($order->user_id !== auth()->id(), 403)` dan `abort_if($shipment->courier_id !== auth()->id(), 403)`

## 7. ERD

![ERD ExoticVault](docs/erd-exoticvault.png)

Diagram di atas dibagi jadi tiga kelompok

| Kelompok | Tabel | Isi |
| --- | --- | --- |
| Autentikasi & Peran | `roles`, `users` | Role pengguna dan akun yang login |
| Data Master (M1-M3) | `categories`, `suppliers`, `products` | Data inti yang dipakai transaksi |
| Transaksi (T1-T5) | `orders`, `order_items`, `order_approvals`, `restocks`, `shipments`, `warranty_claims` | Semua proses bisnis dari checkout sampai klaim garansi |

Cara baca diagramnya

- **PK** = primary key, **FK** = foreign key, **UK** = unique key
- Arah panah artinya **satu ke banyak**, contohnya satu `supplier` punya banyak `products`, satu `order` punya banyak `order_items`
- Nama kolom penghubung kelihatan langsung di tabel tujuan, misalnya `products.supplier_id` dan `restocks.product_id`

Relasi utamanya

| Dari | Ke | Arti |
| --- | --- | --- |
| `roles` | `users` | Satu role dipakai banyak user |
| `users` | `orders` | Customer bikin pesanan |
| `orders` | `order_items` | Satu pesanan isinya banyak item |
| `products` | `order_items` | Produk bisa muncul di banyak item pesanan |
| `categories` | `products` | Satu kategori ngelompokin banyak produk |
| `suppliers` | `products` | Satu supplier masok banyak produk |
| `suppliers` | `restocks` | Satu supplier ngirim banyak batch restock |
| `products` | `restocks` | Stok satu produk bisa nambah lewat banyak restock |
| `users` | `restocks` | Admin nyatet barang masuk (`received_by`) |
| `orders` | `order_approvals` | Verifikasi pembayaran per pesanan |
| `users` | `order_approvals` | Admin yang verifikasi (`verified_by`) |
| `orders` | `shipments` | Pesanan dikirim lewat penugasan kurir |
| `users` | `shipments` | Admin pembuat tugas (`assigned_by`) dan kurir (`courier_id`) |
| `order_items` | `warranty_claims` | Klaim garansi nunjuk item pesanan tertentu |
| `users` | `warranty_claims` | Customer pengaju klaim dan admin peninjau (`reviewed_by`) |

> Catatan: `orders`, `order_items`, `order_approvals`, `shipments`, dan `warranty_claims` di ERD masih rancangan
> Migrasinya baru ada buat `roles`, `users`, `categories`, `suppliers`, `products`, dan `restocks`

Aturan yang dipegang di database

- Foreign key yang udah ada (`products` ke `categories`/`suppliers`, `restocks` ke `suppliers`/`products`/`users`) pakai `onDelete('restrict')`, jadi data master yang udah dipakai transaksi nggak bisa dihapus sembarangan
- Kalau penghapusan tetap dicoba, aplikasi nangkep `QueryException` kode `23503` dan nampilin flash error yang jelas, bukan halaman 500

Sumber diagram ada di `docs/erd-exoticvault.dot` (Graphviz)
Hasil render tersedia sebagai `docs/erd-exoticvault.png` dan `docs/erd-exoticvault.svg`

## 8. Pembagian Tugas (Lampiran B)

| Anggota | Peran | Modul Utama | Deliverable Kunci |
| --- | --- | --- | --- |
| Anggota 1 (Ketua) | Tech Lead, Infra & Security | M1 Products, T1 Checkout | Setup GitHub, Docker, PostgreSQL, NGINX, autentikasi, RBAC, CRUD produk, checkout multi-item pakai `DB::transaction()` |
| Anggota 2 | Frontend, UI & Catalog Lead | M2 Categories, T2 Approval | Layout Blade, katalog publik, dashboard per peran, CRUD kategori, verifikasi pembayaran & rollback stok |
| Anggota 3 | Operations, Logistics & Docs Lead | M3 Suppliers, T3 Restock | CRUD supplier, form restock + stok otomatis, README & ERD, feature test RBAC/validasi/stok |
| Anggota 4 | Courier Dispatch, Post-Sales & Analytics Lead | T4 Shipments, T5 Warranty, Report | Penugasan kurir, workflow status pengiriman, klaim DOA, laporan rekap Query Builder |

## 9. Bagian Kode yang Penting

Bagian ini ngejelasin cara kerja kode M3 dan T3 langkah demi langkah, termasuk alasan kenapa ditulis begitu
Komentar singkatnya juga ada langsung di file masing-masing

### 9.1 Peta file Role 3

| File | Isinya | Tugas |
| --- | --- | --- |
| `app/Http/Controllers/Admin/SupplierController.php` | Controller supplier | Ngatur daftar, form, simpan, detail, edit, update, dan hapus supplier |
| `app/Http/Controllers/Admin/RestockController.php` | Controller restock | Ngatur daftar barang masuk, form restock, simpan transaksi, dan detail restock |
| `app/Http/Requests/Admin/SupplierRequest.php` | Validasi supplier | Ngecek input supplier sebelum masuk database |
| `app/Http/Requests/Admin/RestockRequest.php` | Validasi restock | Ngecek input restock, termasuk kecocokan supplier dan produk |
| `app/Models/Supplier.php` | Model supplier | Nyimpen daftar kolom yang boleh diisi dan relasi ke produk/restock |
| `app/Models/Restock.php` | Model restock | Sama kayak supplier, plus pengaturan tipe data biaya dan tanggal |
| `database/migrations/2026_12_05_083424_create_restocks_table.php` | Struktur tabel `restocks` | Bikin tabel beserta foreign key-nya |
| `tests/Feature/RoleAccessTest.php` | Tes RBAC | Buktiin role yang salah beneran dapat 403 |
| `tests/Feature/SupplierCrudTest.php` | Tes supplier | Buktiin validasi dan aturan hapus supplier jalan |
| `tests/Feature/RestockManagementTest.php` | Tes restock | Buktiin stok nambah dan status produk ikut berubah |

Alur besarnya selalu sama, **route** manggil **controller**, controller pakai **FormRequest** buat validasi, lalu **model** nyimpen ke database, dan hasilnya dikirim balik ke **Blade view**

### 9.2 CRUD supplier, method per method

Route supplier dibikin dengan satu baris

```php
Route::resource('suppliers', SupplierController::class);
```

Satu baris itu otomatis bikin tujuh route, `index`, `create`, `store`, `show`, `edit`, `update`, dan `destroy`
Jadi kita nggak perlu nulis tujuh route manual

**`index()`: daftar supplier**

```php
$query = Supplier::withCount(['products', 'restocks']);

if ($request->filled('search')) {
    $term = '%'.mb_strtolower(trim((string) $request->input('search'))).'%';

    $query->where(function ($query) use ($term) {
        $query->whereRaw('LOWER(name) LIKE ?', [$term])
            ->orWhereRaw('LOWER(contact_person) LIKE ?', [$term])
            ->orWhereRaw('LOWER(city) LIKE ?', [$term])
            ->orWhereRaw("LOWER(COALESCE(specialty, '')) LIKE ?", [$term]);
    });
}

$suppliers = $query->orderBy('name')->paginate(10)->withQueryString();
```

Penjelasan baris per baris

- `Supplier::withCount(['products', 'restocks'])` nyiapin query supplier sekaligus ngitung berapa produk dan berapa restock yang dimiliki tiap supplier, jadi hasil hitungannya bisa dipakai di tampilan tanpa query tambahan di dalam loop
- `$request->filled('search')` ngecek apakah kolom pencarian diisi, kalau kosong semua supplier ditampilin
- `$term = '%'...'%'` mbungkus kata kunci pakai `%`, tanda "apa aja sebelum dan sesudah", jadi nyari `gecko` tetap nemu `Surabaya Gecko Farm`
- `mb_strtolower(trim(...))` ngehapus spasi di ujung kata kunci dan ngecilin hurufnya, biar `Gecko`, `gecko`, dan `GECKO` dianggap sama
- `where(function ...)` ngelompokin beberapa kondisi `orWhere` dalam satu tanda kurung, tanpa ini kondisi `OR` bisa bocor dan ngembaliin data yang salah
- `LOWER(name) LIKE ?` mbandingin kolom dalam huruf kecil, `COALESCE(specialty, '')` ngganti `specialty` yang `NULL` jadi string kosong biar perbandingan tetap aman
- `orderBy('name')` ngurutin hasil sesuai nama supplier
- `paginate(10)` mbatesin 10 baris per halaman
- `withQueryString()` bikin kata kunci pencarian tetap nempel saat pindah ke halaman berikutnya, tanpa ini halaman 2 bakal balik nampilin semua data

**`store()`: simpan supplier baru**

```php
Supplier::create($request->validated());
```

`$request->validated()` cuma ngambil data yang lolos aturan validasi
`Supplier::create()` lalu ngisi kolom sesuai daftar `$fillable` di model
Kolom yang nggak ada di `$fillable` nggak bakal masuk, jadi input liar dari luar form nggak bisa ikut kesimpen

**`show()`: detail supplier**

```php
$supplier->loadCount(['products', 'restocks']);
$products = $supplier->products()->with('category')->orderBy('name')->get();
$restocks = $supplier->restocks()->with('product')->latest('restocked_at')->limit(20)->get();
```

Halaman detail nampilin jumlah produk dan restock, daftar produk yang dipasok beserta kategorinya, dan 20 restock terakhir
`with('category')` dan `with('product')` ngambil relasi sekaligus biar nggak terjadi query berulang di dalam loop

**`update()`: simpan perubahan**

```php
$supplier->update($request->validated());
```

Sama kayak `store()`, tapi data yang diubah adalah supplier yang udah ada
`SupplierRequest` otomatis ngeabaikan nama supplier itu sendiri saat ngecek keunikan, jadi nyimpen ulang tanpa ganti nama nggak dianggap duplikat

**`destroy()`: hapus supplier**

```php
try {
    $supplier->delete();

    return redirect()
        ->route('admin.suppliers.index')
        ->with('success', 'Data breeder / supplier berhasil dihapus.');
} catch (QueryException $exception) {
    if ($this->isForeignKeyViolation($exception)) {
        return redirect()
            ->route('admin.suppliers.index')
            ->with('error', 'Supplier tidak dapat dihapus karena masih terhubung dengan produk atau riwayat restock.');
    }

    throw $exception;
}
```

Penjelasannya

- `$supplier->delete()` minta database ngehapus satu baris supplier
- Kalau supplier masih dipakai `products` atau `restocks`, database nolak karena foreign key pakai `onDelete('restrict')`, lalu Laravel ngelempar `QueryException`
- `catch (QueryException $exception)` nangkep error itu, kalau kodenya `23503` (kode *foreign key violation* PostgreSQL), admin dibalikin ke daftar supplier dengan flash message yang jelas
- Kalau error-nya bukan soal foreign key, `throw $exception` nerusin error biar masalah lain nggak ikut kesembunyiin

**`isForeignKeyViolation()`: penerjemah kode error**

```php
return $exception->getCode() === '23503'
    || str_contains(strtolower($exception->getMessage()), 'foreign key constraint');
```

PostgreSQL pakai kode `23503`
SQLite, yang dipakai saat test, laporin masalah yang sama lewat teks `foreign key constraint`
Dua pengecekan ini bikin perilakunya sama di database asli dan di test

### 9.3 Restock: dari form sampai stok bertambah

Route restock cuma buka empat aksi

```php
Route::resource('restocks', RestockController::class)->only(['index', 'create', 'store', 'show']);
```

Restock sengaja nggak punya `edit`, `update`, atau `destroy`
Catatan barang masuk itu riwayat, jadi kalau ada kesalahan lebih aman dicatat sebagai koreksi baru daripada diubah atau dihapus

**Langkah 1: `create()` nyiapin pilihan**

```php
$suppliers = Supplier::with(['products' => fn ($query) => $query->orderBy('name')])
    ->orderBy('name')
    ->get();

$products = Product::with('supplier')->orderBy('name')->get();
```

Halaman form butuh dua daftar, supplier beserta produknya, dan semua produk sebagai cadangan
`with([...])` memuat produk milik tiap supplier sekaligus, jadi dropdown bisa langsung tahu produk mana yang cocok sama supplier mana

**Langkah 2: `store()` nyiapin data**

```php
$data = $request->validated();
$data['received_by'] = auth()->id();
$data['restocked_at'] = $data['restocked_at'] ?? now();
```

`received_by` nggak diambil dari form, tapi dari user yang sedang login
Ini ncegah orang ngaku-ngaku sebagai admin lain
Kalau tanggal barang masuk dikosongin, sistem pakai waktu sekarang

**Langkah 3: semua perubahan dibungkus transaksi**

```php
$restock = DB::transaction(function () use ($data) {
    $restock = Restock::create($data);

    $product = Product::whereKey($data['product_id'])->lockForUpdate()->firstOrFail();
    $product->stock += $data['qty_added'];

    if ($product->status === 'out_of_stock' && $product->stock > 0) {
        $product->status = 'available';
    }

    $product->save();

    return $restock;
});
```

Yang terjadi di dalam `DB::transaction()`

1. `Restock::create($data)` nyatet barang masuk ke tabel `restocks`
2. `Product::whereKey(...)->lockForUpdate()->firstOrFail()` ngambil produk yang dipilih dan ngunci barisnya sampai transaksi selesai, ini kayak naruh tanda "sedang dipakai" di pintu gudang biar dua admin yang restock barengan nggak saling nimpa stok
3. `$product->stock += $data['qty_added']` nambah stok sesuai jumlah barang masuk
4. Kalau status produk `out_of_stock` dan stoknya sekarang lebih dari 0, status diubah jadi `available`
5. `$product->save()` nyimpen perubahan stok dan status

Kalau salah satu langkah gagal, seluruh transaksi dibatalin
Restock nggak tercatat dan stok nggak berubah, jadi nggak ada data setengah jadi

**Langkah 4: `index()` dan `show()` nampilin riwayat**

`index()` nampilin daftar restock dengan filter supplier, produk, dan rentang tanggal
`show()` nampilin satu restock beserta supplier, produk, kategori, dan admin yang nerima

### 9.4 Validasi restock: dua lapis pengaman

Aturan dasarnya ada di `RestockRequest::rules()`

```php
'supplier_id' => ['required', 'exists:suppliers,id'],
'product_id' => ['required', 'exists:products,id'],
'qty_added' => ['required', 'integer', 'min:1'],
'unit_cost' => ['required', 'numeric', 'min:0'],
'batch_notes' => ['nullable', 'string', 'max:1000'],
'restocked_at' => ['nullable', 'date'],
```

Artinya supplier dan produk wajib dipilih dan harus beneran ada di database, jumlah minimal 1, biaya satuan nggak boleh negatif, catatan boleh kosong, dan tanggal boleh kosong

Lalu ada pengecekan tambahan

```php
$validator->after(function (Validator $validator) {
    $product = Product::find($this->input('product_id'));

    if ($product && (int) $product->supplier_id !== (int) $this->input('supplier_id')) {
        $validator->errors()->add(
            'product_id',
            'Produk yang dipilih bukan berasal dari supplier yang dipilih.'
        );
    }
});
```

`exists` cuma mastiin supplier dan produk ada, tapi belum tentu keduanya berpasangan
Pengecekan ini mastiin produk yang di-restock memang berasal dari supplier yang dipilih
Tanpa ini, admin bisa nyatet restock ikan dari supplier yang sebenarnya masok reptil

### 9.5 Model dan migration

`Supplier` nyimpen `$fillable` berisi `name`, `contact_person`, `phone`, `city`, dan `specialty`
Relasinya

```php
public function products(): HasMany
{
    return $this->hasMany(Product::class);
}

public function restocks(): HasMany
{
    return $this->hasMany(Restock::class);
}
```

`Restock` punya `$fillable` buat kolom transaksi, `casts()` biar `unit_cost` selalu decimal dua angka dan `restocked_at` jadi objek tanggal, serta relasi `belongsTo` ke `supplier`, `product`, dan `user` lewat `received_by`

Migration `restocks` bikin kolom sesuai briefing, lalu nyambungin foreign key

```php
$table->foreignId('supplier_id')->constrained('suppliers')->onDelete('restrict');
$table->foreignId('product_id')->constrained('products')->onDelete('restrict');
$table->foreignId('received_by')->constrained('users')->onDelete('restrict');
```

`onDelete('restrict')` itu alasan kenapa supplier atau produk yang udah punya riwayat restock nggak bisa dihapus
Database ikut jaga integritas data, bukan cuma kode aplikasi

### 9.6 Test sebagai bukti

| File test | Yang dibuktiin |
| --- | --- |
| `RoleAccessTest` | Guest diarahin ke login, customer dan courier dapat 403 di route admin, admin bisa buka semuanya |
| `SupplierCrudTest` | Supplier bisa dibikin, field wajib ditolak kalau kosong, nama nggak boleh dobel, update jalan, dan supplier yang dipakai produk/restock nggak bisa dihapus |
| `RestockManagementTest` | Restock nambah stok, ngubah `out_of_stock` jadi `available`, nggak ngubah `quarantine`, dan nolak produk dari supplier yang salah |

Test ini yang bikin perubahan kode bisa dicek ulang tanpa harus klik manual di browser

## 10. Instalasi dengan Docker

Prasyarat: Docker Desktop / Docker Engine dan Docker Compose

```bash
# 1. Clone repository & pilih branch develop
git clone https://github.com/han7548/exoticvault-uas.git
cd exoticvault-uas
git checkout develop

# 2. File environment
cp .env.example .env

# 3. Build & nyalakan container
docker compose up -d --build

# 4. Dependency, application key, dan database
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app php artisan storage:link
```

Aplikasi jalan di **http://localhost:8080**

> Kalau port `5433` udah dipakai PostgreSQL lain di laptop, mapping port di `compose.yaml` bisa diganti, misalnya jadi `5544:5432`, dan `DB_PORT` di `.env` disesuaikan

## 11. Instalasi Tanpa Docker

Prasyarat: PHP >= 8.3 dengan ekstensi `pdo_pgsql`, `mbstring`, `gd`, `zip`, Composer, Node.js >= 18, dan PostgreSQL 16

```bash
# 1. Clone repository
git clone https://github.com/han7548/exoticvault-uas.git
cd exoticvault-uas
git checkout develop

# 2. Dependency PHP & environment
composer install
cp .env.example .env
php artisan key:generate

# 3. Konfigurasi database di .env
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=exoticvault
# DB_USERNAME=postgres
# DB_PASSWORD=secret

# 4. Migrasi & seed
php artisan migrate:fresh --seed
php artisan storage:link

# 5. Build aset frontend
npm install
npm run build

# 6. Server lokal
php artisan serve
```

Alamat aplikasi: **http://127.0.0.1:8000**

## 12. Akun Seeder

Semua akun pakai password `password`

| Peran | Email | Password |
| --- | --- | --- |
| Admin | `admin@exoticvault.test` | `password` |
| Customer | `customer@exoticvault.test` | `password` |
| Courier | `kurir@exoticvault.test` | `password` |

## 13. Pengujian

```bash
# Semua test
php artisan test --compact

# Test RBAC, CRUD supplier, dan restock
php artisan test --compact tests/Feature/RoleAccessTest.php
php artisan test --compact tests/Feature/SupplierCrudTest.php
php artisan test --compact tests/Feature/RestockManagementTest.php

# Format kode
vendor/bin/pint --dirty --format agent
```

Yang dicek di test Role 3

- **RBAC**: guest dilempar ke login, customer dan courier dapat **403** di semua route admin yang udah ada (products, suppliers, restocks), termasuk saat nyoba POST
- **Validasi CRUD supplier**: field wajib, nama nggak boleh dobel, update, dan hapus
- **Foreign key**: supplier yang masih dipakai produk **atau** riwayat restock nggak bisa dihapus, dan muncul flash error yang jelas, bukan halaman 500
- **Transaksi restock**: stok nambah, status `out_of_stock` berubah jadi `available`, status `quarantine` tetap, dan produk harus berasal dari supplier yang dipilih

## 14. Alur Git Tim

```bash
git checkout develop
git pull origin develop
git checkout -b feat/nama-fitur develop
# ... perubahan fitur ...
git push -u origin feat/nama-fitur
# Pull Request ke develop (bukan main)
```

- `main` isinya kode produksi dan diproteksi
- `develop` jadi tempat integrasi semua fitur
- Setiap PR ke `develop` minimal butuh 1 review dari Ketua Tim atau Anggota 4
