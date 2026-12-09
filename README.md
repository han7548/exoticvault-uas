# ExoticVault

**Toko online satwa eksotis & ikan predator — dari katalog sampai garansi DOA.**

ExoticVault mengurus seluruh alur toko dalam satu aplikasi: pengunjung lihat katalog, customer checkout beberapa item sekaligus, admin cek bukti transfer dan kesiapan kirim, barang masuk dari breeder dicatat, kurir mengantar pesanan, dan kalau satwa mati saat tiba, customer bisa ajukan klaim garansi *Live Arrival* (DOA).

## Alur Bisnis Singkat

1. **Guest** buka katalog publik, cari/filter kategori, lalu daftar akun sebagai `customer`.
2. **Customer** checkout beberapa item sekaligus, isi alamat kirim, dan upload bukti transfer. Stok produk langsung berkurang.
3. **Admin** cek bukti bayar dan kesiapan satwa, lalu pilih **Approve** atau **Reject**. Kalau ditolak, stok dikembalikan.
4. Kalau stok menipis, **Admin** catat barang masuk dari breeder/supplier. Stok otomatis bertambah.
5. Pesanan `approved` dikemas (kantong oksigen / *heat pack*), lalu ditugaskan ke **Kurir**.
6. **Kurir** lihat tugas antar miliknya dan update status: `picked_up` → `in_transit` → `delivered`.
7. Kalau satwa mati saat tiba (DOA), **Customer** ajukan klaim pakai bukti foto/video unboxing, lalu **Admin** yang memutuskan.

## Teknologi yang Dipakai

| Bagian | Teknologi |
| --- | --- |
| Framework | Laravel 13.x (PHP >= 8.3) |
| Database | PostgreSQL 16 |
| Tampilan | Blade + Tailwind CSS |
| Web server | NGINX (di dalam Docker) |
| Container | Docker + Docker Compose |
| Testing | PHPUnit 12 |
| Version control | Git & GitHub |

## Siapa Saja yang Pakai

| Peran | Bisa ngapain |
| --- | --- |
| Guest | Lihat katalog publik, filter kategori, buka detail produk, dan baca kebijakan toko. |
| Admin / Store Keeper | Kelola master data, verifikasi pembayaran, catat restock, tugaskan kurir, dan selesaikan klaim garansi. |
| Customer | Checkout multi-item, upload bukti transfer, lacak pengiriman, dan ajukan klaim DOA. |
| Courier / Kurir | Lihat tugas antar miliknya, baca catatan penanganan satwa, dan update status pengiriman. |

## Modul & Status

| Kode | Modul | PIC | Status |
| --- | --- | --- | --- |
| M1 | Products (katalog satwa & perlengkapan) | Anggota 1 | Selesai |
| M2 | Categories | Anggota 2 | Belum dikerjakan |
| M3 | Suppliers / Breeder | Anggota 3 | Selesai |
| T1 | Order Checkout (`orders`, `order_items`) | Anggota 1 | Belum dikerjakan |
| T2 | Order Verification (`order_approvals`) | Anggota 2 | Belum dikerjakan |
| T3 | Supplier Restock (`restocks`) | Anggota 3 | Selesai |
| T4 | Courier Dispatch & Delivery (`shipments`) | Anggota 4 | Belum dikerjakan |
| T5 | Warranty / DOA Claims (`warranty_claims`) | Anggota 4 | Belum dikerjakan |
| Report | Query Builder Recap Report (join, groupBy, SUM/COUNT + filter tanggal) | Anggota 4 | Belum dikerjakan |

> Tabel ini sengaja dibuat apa adanya, sesuai kode yang benar-benar ada di repository per 9 Desember 2026. M1 sudah masuk `develop`; M3/T3 masih di branch `feat/m3-suppliers-t3-restock` dan menunggu PR. Jangan lupa update kolom Status setiap ada modul baru yang masuk `develop`.

## Matriks Hak Akses (Lampiran A)

Keterangan: **C** = Create, **R** = Read, **U** = Update, **D** = Delete, **-** = tidak punya akses (403 atau dilempar ke halaman login).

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

Yang menjaga aturan ini di sisi server:

- Route admin pakai `middleware('role:admin')`, customer `role:customer`, courier `role:courier`.
- Kalau sudah login tapi salah peran, middleware balikin **HTTP 403**.
- Data milik orang lain juga dicek, misalnya `abort_if($order->user_id !== auth()->id(), 403)` dan `abort_if($shipment->courier_id !== auth()->id(), 403)`.

## ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    ROLES ||--o{ USERS : "dimiliki oleh"
    USERS ||--o{ ORDERS : "membuat pesanan"
    USERS ||--o{ ORDER_APPROVALS : "memverifikasi"
    USERS ||--o{ RESTOCKS : "menerima barang"
    USERS ||--o{ SHIPMENTS : "ditugaskan sebagai kurir"
    USERS ||--o{ SHIPMENTS : "membuat penugasan"
    USERS ||--o{ WARRANTY_CLAIMS : "mengajukan klaim"
    USERS ||--o{ WARRANTY_CLAIMS : "meninjau klaim"

    CATEGORIES ||--o{ PRODUCTS : "mengelompokkan"
    SUPPLIERS ||--o{ PRODUCTS : "memasok"
    SUPPLIERS ||--o{ RESTOCKS : "mengirim restock"
    PRODUCTS ||--o{ ORDER_ITEMS : "dipesan sebagai"
    PRODUCTS ||--o{ RESTOCKS : "ditambah stoknya"

    ORDERS ||--|{ ORDER_ITEMS : "berisi"
    ORDERS ||--o{ ORDER_APPROVALS : "diverifikasi melalui"
    ORDERS ||--o{ SHIPMENTS : "dikirim melalui"
    ORDER_ITEMS ||--o{ WARRANTY_CLAIMS : "diklaim"

    ROLES {
        bigint id PK
        string name UK
        string label
    }

    USERS {
        bigint id PK
        bigint role_id FK
        string name
        string email UK
        string password
    }

    CATEGORIES {
        bigint id PK
        string name UK
        string slug UK
        boolean requires_special_shipping
    }

    SUPPLIERS {
        bigint id PK
        string name UK
        string contact_person
        string phone
        string city
        string specialty
    }

    PRODUCTS {
        bigint id PK
        bigint category_id FK
        bigint supplier_id FK
        string sku UK
        string name
        string species_morph
        decimal price
        int stock
        boolean is_live_animal
        string status
        string image_path
        text description
    }

    RESTOCKS {
        bigint id PK
        bigint supplier_id FK
        bigint product_id FK
        bigint received_by FK
        int qty_added
        decimal unit_cost
        text batch_notes
        timestamp restocked_at
    }

    ORDERS {
        bigint id PK
        bigint user_id FK
        string invoice_number UK
        text delivery_address
        string city_area
        string recipient_phone
        decimal total_amount
        string payment_proof_path
        string status
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        int qty
        decimal unit_price
        decimal subtotal
    }

    ORDER_APPROVALS {
        bigint id PK
        bigint order_id FK
        bigint verified_by FK
        string decision
        text admin_notes
        timestamp verified_at
    }

    SHIPMENTS {
        bigint id PK
        bigint order_id FK
        bigint assigned_by FK
        bigint courier_id FK
        string vehicle_type
        text handling_notes
        string delivery_status
        string recipient_received_by
        string delivery_proof_path
        timestamp delivered_at
    }

    WARRANTY_CLAIMS {
        bigint id PK
        bigint order_item_id FK
        bigint user_id FK
        bigint reviewed_by FK
        string issue_type
        string proof_url
        text description
        string claim_status
        string resolution
        text admin_response
        timestamp resolved_at
    }
```

![ERD ExoticVault](docs/erd-exoticvault.png)

Kalau butuh gambar buat laporan, tinggal ambil `docs/erd-exoticvault.png` (PNG, background putih) atau `docs/erd-exoticvault.svg` (vektor, tidak pecah saat di-zoom). Sumber Mermaid-nya ada di blok di atas, jadi kalau skema berubah, edit blok itu lalu render ulang.

> Catatan: `orders`, `order_items`, `order_approvals`, `shipments`, dan `warranty_claims` di ERD masih rancangan. Migrasinya baru ada untuk `roles`, `users`, `categories`, `suppliers`, `products`, dan `restocks`.

Aturan yang dipegang di database:

- Foreign key yang sudah ada (`products` → `categories`/`suppliers`, `restocks` → `suppliers`/`products`/`users`) memakai `onDelete('restrict')`, jadi data master yang sudah dipakai transaksi tidak bisa dihapus sembarangan.
- Kalau tetap dicoba hapus, aplikasi menangkap `QueryException` kode `23503` dan menampilkan flash error yang jelas — bukan halaman 500.

## Pembagian Tugas Tim (Lampiran B)

| Anggota | Peran | Modul Utama | Deliverable Kunci |
| --- | --- | --- | --- |
| Anggota 1 (Ketua) | Tech Lead, Infra & Security | M1 Products, T1 Checkout | Setup GitHub, Docker, PostgreSQL, NGINX, autentikasi, RBAC, CRUD produk, checkout multi-item pakai `DB::transaction()` |
| Anggota 2 | Frontend, UI & Catalog Lead | M2 Categories, T2 Approval | Layout Blade, katalog publik, dashboard per peran, CRUD kategori, verifikasi pembayaran & rollback stok |
| Anggota 3 | Operations, Logistics & Docs Lead | M3 Suppliers, T3 Restock | CRUD supplier, form restock + stok otomatis, README & ERD, feature test RBAC/validasi/stok |
| Anggota 4 | Courier Dispatch, Post-Sales & Analytics Lead | T4 Shipments, T5 Warranty, Report | Penugasan kurir, workflow status pengiriman, klaim DOA, laporan rekap Query Builder |

## Cara Menjalankan (Docker, disarankan)

Yang perlu ada dulu: Docker Desktop / Docker Engine + Docker Compose.

```bash
# 1. Clone repo, lalu pindah ke branch develop
git clone https://github.com/han7548/exoticvault-uas.git
cd exoticvault-uas
git checkout develop

# 2. Siapkan file environment
cp .env.example .env

# 3. Build & nyalakan container
docker compose up -d --build

# 4. Install dependency, generate key, isi database
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app php artisan storage:link
```

Setelah itu buka **http://localhost:8080**.

> Kalau port `5433` sudah dipakai PostgreSQL lain di laptopmu, ganti mapping port di `compose.yaml` (misalnya jadi `5544:5432`) lalu sesuaikan `DB_PORT` di `.env`.

## Cara Menjalankan Tanpa Docker

Yang perlu ada: PHP >= 8.3 dengan ekstensi `pdo_pgsql`, `mbstring`, `gd`, `zip`; Composer; Node.js >= 18; PostgreSQL 16.

```bash
# 1. Clone repo
git clone https://github.com/han7548/exoticvault-uas.git
cd exoticvault-uas
git checkout develop

# 2. Dependency PHP & environment
composer install
cp .env.example .env
php artisan key:generate

# 3. Sesuaikan koneksi database di .env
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

# 6. Jalankan server
php artisan serve
```

Buka **http://127.0.0.1:8000**.

## Akun Seeder

| Peran | Email | Password |
| --- | --- | --- |
| Admin | `admin@exoticvault.test` | `password` |
| Customer | `customer@exoticvault.test` | `password` |
| Courier | `kurir@exoticvault.test` | `password` |

## Testing

```bash
# Semua test
php artisan test --compact

# Test RBAC, CRUD supplier, dan restock
php artisan test --compact tests/Feature/RoleAccessTest.php
php artisan test --compact tests/Feature/SupplierCrudTest.php
php artisan test --compact tests/Feature/RestockManagementTest.php

# Rapikan format kode
vendor/bin/pint --dirty --format agent
```

Yang dicek di test Role 3:

- **RBAC**: guest dilempar ke login; customer dan courier dapat **403** di semua route admin yang sudah ada (products, suppliers, restocks), termasuk kalau coba POST.
- **Validasi CRUD supplier**: field wajib, nama tidak boleh dobel, update, dan hapus.
- **Foreign key**: supplier yang masih dipakai produk **atau** riwayat restock tidak bisa dihapus, dan muncul flash error yang jelas (bukan halaman 500).
- **Transaksi restock**: stok bertambah, status `out_of_stock` berubah jadi `available`, status `quarantine` tetap, dan produk harus berasal dari supplier yang dipilih.

## Alur Git Tim

```bash
git checkout develop
git pull origin develop
git checkout -b feat/nama-fitur develop
# ... kerjakan fiturnya ...
git push -u origin feat/nama-fitur
# Ajukan Pull Request ke develop (bukan main)
```

- `main` isinya kode produksi dan diproteksi.
- `develop` jadi tempat integrasi semua fitur.
- Setiap PR ke `develop` minimal butuh 1 review dari Ketua Tim atau Anggota 4.

## Lisensi

Proyek ini dibuat untuk keperluan UAS Pemrograman Web (Framework).
