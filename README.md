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
9. [Instalasi dengan Docker](#9-instalasi-dengan-docker)
10. [Instalasi Tanpa Docker](#10-instalasi-tanpa-docker)
11. [Akun Seeder](#11-akun-seeder)
12. [Pengujian](#12-pengujian)

## 1. Apa Itu ExoticVault

Toko satwa eksotis punya masalah yang nggak dialami toko biasa
Stoknya hidup, jadi harus dicek kesehatannya dan kadang dikarantina dulu
Pengirimannya butuh perlakuan khusus, reptil dikemas pakai *heat pack*, ikan predator dikirim pakai oksigen
Kalau ada yang mati di jalan, customer butuh prosedur klaim yang jelas

ExoticVault ngerangkum semua itu jadi satu alur
Pengunjung bisa lihat katalog dulu, customer bisa checkout beberapa barang sekaligus dan upload bukti transfer, admin bisa verifikasi pembayaran dan nyatet barang masuk, kurir bisa update status pengiriman, dan customer bisa ajukan klaim garansi kalau satwa sampai dalam kondisi nggak beres

Fitur utamanya

- Katalog publik berisi produk dan satwa, lengkap dengan kategori, harga, stok, dan status ketersediaan
- Checkout multi-item dalam satu pesanan, plus upload bukti transfer
- Verifikasi pembayaran oleh admin, dengan pengembalian stok otomatis kalau pesanan ditolak
- Pencatatan restock dari breeder atau supplier, stok produk otomatis bertambah
- Penugasan kurir dan update status pengiriman
- Klaim garansi DOA atau kerusakan, lalu diselesaikan admin
- Laporan rekap penjualan, pengiriman, dan belanja restock

## 2. Peran Pengguna

| Peran | Bisa ngapain |
| --- | --- |
| Guest | Lihat katalog publik, cari dan filter kategori, buka detail produk, baca kebijakan toko, lalu daftar akun |
| Admin / Store Keeper | Kelola data master, verifikasi pembayaran, catat restock, tugasin kurir, dan selesaiin klaim garansi |
| Customer | Checkout beberapa item sekaligus, upload bukti transfer, lacak pengiriman, dan ajukan klaim DOA |
| Courier / Kurir | Lihat tugas antar miliknya, baca catatan penanganan satwa, dan update status pengiriman |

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

| Kode | Modul | Fungsi | PIC |
| --- | --- | --- | --- |
| M1 | Products | Katalog satwa dan perlengkapan, lengkap dengan harga, stok, status, dan foto | Anggota 1 |
| M2 | Categories | Pengelompokan produk dan penanda perlunya pengiriman khusus | Anggota 2 |
| M3 | Suppliers | Data breeder atau supplier, kontak, kota, dan spesialisasi | Anggota 3 |
| T1 | Order Checkout | Checkout multi-item, data pesanan, dan pengurangan stok otomatis | Anggota 1 |
| T2 | Order Verification | Verifikasi pembayaran oleh admin, stok dikembalikan kalau ditolak | Anggota 2 |
| T3 | Supplier Restock | Pencatatan barang masuk dan penambahan stok produk otomatis | Anggota 3 |
| T4 | Courier Dispatch | Penugasan kurir, catatan handling, dan update status pengiriman | Anggota 4 |
| T5 | Warranty Claims | Klaim DOA atau kerusakan dari customer dan penyelesaian oleh admin | Anggota 4 |
| Report | Query Builder Recap | Rekap penjualan, pengiriman, dan belanja restock dengan filter tanggal | Anggota 4 |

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

Hak akses dicek di server lewat middleware role
Kalau udah login tapi salah peran, hasilnya **403**, bukan cuma tombol yang disembunyiin
Data milik orang lain juga dicek, jadi customer nggak bisa buka pesanan user lain dan kurir nggak bisa buka tugas kurir lain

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
- Arah panah artinya **satu ke banyak**, contohnya satu supplier punya banyak produk, satu pesanan punya banyak item
- Nama kolom penghubung kelihatan langsung di tabel tujuan, misalnya `products.supplier_id` dan `restocks.product_id`

Data master yang udah dipakai transaksi nggak bisa dihapus sembarangan
Database menolak lewat foreign key, lalu aplikasi nampilin pesan error yang jelas, bukan halaman 500

> Catatan: `orders`, `order_items`, `order_approvals`, `shipments`, dan `warranty_claims` di ERD masih rancangan
> Migrasinya baru ada buat `roles`, `users`, `categories`, `suppliers`, `products`, dan `restocks`

Sumber diagram ada di `docs/erd-exoticvault.dot` (Graphviz)
Hasil render tersedia sebagai `docs/erd-exoticvault.png` dan `docs/erd-exoticvault.svg`

## 8. Pembagian Tugas (Lampiran B)

| Anggota | Peran | Modul Utama | Deliverable Kunci |
| --- | --- | --- | --- |
| Anggota 1 (Ketua) | Tech Lead, Infra & Security | M1 Products, T1 Checkout | Setup GitHub, Docker, PostgreSQL, NGINX, autentikasi, RBAC, CRUD produk, checkout multi-item |
| Anggota 2 | Frontend, UI & Catalog Lead | M2 Categories, T2 Approval | Layout Blade, katalog publik, dashboard per peran, CRUD kategori, verifikasi pembayaran & rollback stok |
| Anggota 3 | Operations, Logistics & Docs Lead | M3 Suppliers, T3 Restock | CRUD supplier, form restock + stok otomatis, README & ERD, feature test RBAC/validasi/stok |
| Anggota 4 | Courier Dispatch, Post-Sales & Analytics Lead | T4 Shipments, T5 Warranty, Report | Penugasan kurir, workflow status pengiriman, klaim DOA, laporan rekap Query Builder |

## 9. Instalasi dengan Docker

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

## 10. Instalasi Tanpa Docker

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

## 11. Akun Seeder

Semua akun pakai password `password`

| Peran | Email | Password |
| --- | --- | --- |
| Admin | `admin@exoticvault.test` | `password` |
| Customer | `customer@exoticvault.test` | `password` |
| Courier | `kurir@exoticvault.test` | `password` |

## 12. Pengujian

```bash
# Semua test
php artisan test --compact

# Test RBAC, CRUD supplier, dan restock
php artisan test --compact tests/Feature/RoleAccessTest.php
php artisan test --compact tests/Feature/SupplierCrudTest.php
php artisan test --compact tests/Feature/RestockManagementTest.php
```

Test Role 3 mencakup hak akses antar role, validasi CRUD supplier, dan perubahan stok saat restock
Totalnya 41 test dengan 144 assertion
