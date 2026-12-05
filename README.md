# ExoticVault

**Sistem Reservasi Online, Pemenuhan Pesanan, Dispatch Kurir & Garansi Live-Arrival untuk Reptil dan Ikan Predator.**

ExoticVault adalah aplikasi web toko satwa eksotis dan ikan predator yang menangani alur bisnis secara end-to-end: katalog publik, checkout multi-item, verifikasi pembayaran, restock dari breeder, penugasan kurir, pelacakan pengiriman, hingga klaim garansi DOA (*Dead on Arrival*).

## Tech Stack

| Komponen | Teknologi |
| --- | --- |
| Framework | Laravel 13.x (PHP >= 8.3) |
| Database | PostgreSQL 16 |
| Tampilan | Blade + Tailwind CSS |
| Web Server | NGINX (Docker) |
| Container | Docker + Docker Compose |
| Testing | PHPUnit 12 |
| Version Control | Git & GitHub |

## Peran Pengguna

| Peran | Deskripsi |
| --- | --- |
| Guest | Melihat katalog publik, filter kategori, detail produk, dan halaman kebijakan toko. |
| Admin / Store Keeper | Mengelola master data, memverifikasi pembayaran, mencatat restock, menugaskan kurir, dan menyelesaikan klaim garansi. |
| Customer | Checkout multi-item, upload bukti transfer, melacak pengiriman, dan mengajukan klaim DOA. |
| Courier / Kurir | Melihat tugas antar miliknya, membaca catatan penanganan satwa, dan memperbarui status pengiriman. |

## Modul & Status Implementasi

| Kode | Modul | Status |
| --- | --- | --- |
| M1 | Products (katalog satwa & perlengkapan) | Selesai |
| M2 | Categories | Selesai |
| M3 | Suppliers / Breeder | Selesai |
| T1 | Order Checkout (`orders`, `order_items`) | Selesai |
| T2 | Order Verification (`order_approvals`) | Selesai |
| T3 | Supplier Restock (`restocks`) | Selesai |
| T4 | Courier Dispatch & Delivery (`shipments`) | Selesai |
| T5 | Warranty / DOA Claims (`warranty_claims`) | Selesai |
| Report | Rekap Query Builder (penjualan, kurir, supplier) | Selesai |

## Matriks Hak Akses (Lampiran A)

Legend: **C** = Create, **R** = Read, **U** = Update, **D** = Delete, **-** = Tidak punya akses (403 / redirect login).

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

Aturan penegakan di sisi server:

- Semua route admin dilindungi `middleware('role:admin')`, customer `role:customer`, dan courier `role:courier`.
- Middleware mengembalikan **HTTP 403** untuk pengguna yang sudah login tetapi salah peran.
- Data milik pengguna dilindungi kepemilikan record, misalnya `abort_if($order->user_id !== auth()->id(), 403)` dan `abort_if($shipment->courier_id !== auth()->id(), 403)`.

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

## Pembagian Tugas Tim (Lampiran B)

| Anggota | Peran | Modul Utama | Deliverable Kunci |
| --- | --- | --- | --- |
| Anggota 1 (Ketua) | Tech Lead, Infra & Security | M1 Products, T1 Checkout | Setup GitHub, Docker, PostgreSQL, NGINX, autentikasi, RBAC, CRUD produk, checkout multi-item dengan `DB::transaction()` |
| Anggota 2 | Frontend, UI & Catalog Lead | M2 Categories, T2 Approval | Layout Blade, katalog publik, dashboard per peran, CRUD kategori, verifikasi pembayaran & rollback stok |
| Anggota 3 | Operations, Logistics & Docs Lead | M3 Suppliers, T3 Restock | CRUD supplier, form restock + penambahan stok otomatis, README & ERD, feature test RBAC/validasi/stok |
| Anggota 4 | Courier Dispatch, Post-Sales & Analytics Lead | T4 Shipments, T5 Warranty, Report | Penugasan kurir, workflow status pengiriman, klaim DOA, laporan rekap Query Builder |

## Instalasi dengan Docker (Direkomendasikan)

Prasyarat: Docker Desktop / Docker Engine + Docker Compose.

```bash
# 1. Clone repository dan masuk ke folder project
git clone https://github.com/han7548/exoticvault-uas.git
cd exoticvault-uas
git checkout develop

# 2. Siapkan environment
cp .env.example .env

# 3. Build dan jalankan container
docker compose up -d --build

# 4. Install dependency, generate key, migrasi & seed
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app php artisan storage:link
```

Buka **http://localhost:8080**.

> Jika port `5433` sudah dipakai PostgreSQL lain di komputer, ubah mapping port pada `compose.yaml` (misalnya `5544:5432`) dan sesuaikan `DB_PORT` di `.env`.

## Instalasi Tanpa Docker (Local)

Prasyarat: PHP >= 8.3 dengan ekstensi `pdo_pgsql`, `mbstring`, `gd`, `zip`; Composer; Node.js >= 18; PostgreSQL 16.

```bash
# 1. Clone repository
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

# Menjalankan formatter
vendor/bin/pint --dirty --format agent
```

Cakupan test Role 3:

- Proteksi RBAC: guest diarahkan ke login, customer/courier mendapat 403 pada route admin.
- Validasi CRUD supplier: field wajib, nama unik, update, dan hapus.
- Integritas foreign key: supplier yang dipakai produk tidak bisa dihapus dan menampilkan flash error.
- Transaksi restock: stok bertambah, status `out_of_stock` berubah menjadi `available`, status `quarantine` dipertahankan, dan validasi supplier-produk harus cocok.

## Alur Git Tim

```bash
git checkout develop
git pull origin develop
git checkout -b feat/nama-fitur develop
# ... kerjakan fitur ...
git push -u origin feat/nama-fitur
# Ajukan Pull Request ke develop (bukan main)
```

- `main` hanya berisi kode produksi dan diproteksi.
- `develop` adalah branch integrasi.
- Setiap PR ke `develop` membutuhkan minimal 1 review dari Ketua Tim atau Anggota 4.

## Lisensi

Proyek ini dibuat untuk keperluan UAS Pemrograman Web (Framework).
