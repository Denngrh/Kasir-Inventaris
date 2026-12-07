# Sistem Transaksi Kasir & Inventaris (POS)

Aplikasi web Point of Sale (POS) dan manajemen inventaris sederhana berbasis **Laravel 13** dan **MySQL**, dilengkapi pengujian otomatis menggunakan **PHPUnit 12** (Whitebox, Blackbox, Greybox, dan Feature Testing dengan pola AAA).

## Fitur Utama

- **Autentikasi & Role Middleware**: Login berbasis session (rate-limit `10x/menit`) dengan dua peran: `admin` dan `kasir`.
- **Dashboard Analitik**: Ringkasan omzet, diskon, PPN, grafik penjualan 7 hari terakhir, 5 produk terlaris, peringatan stok menipis (`<= 5`), dan 5 transaksi terbaru.
- **Manajemen Produk (Admin)**: CRUD produk, penomoran otomatis `BRG-001`, `BRG-002`, dst., validasi harga minimal `Rp100` dan stok `>= 0`, serta proteksi hapus untuk produk yang sudah tercatat di transaksi.
- **Kalkulasi & Checkout Kasir (`TransactionService`)**:
  - **Diskon Member**: `10%` jika `subtotal >= Rp100.000`.
  - **Diskon Non-Member**: `5%` jika `subtotal >= Rp200.000`.
  - **PPN 11%**: dihitung dari subtotal setelah diskon.
  - **Transaksi Atomik**: pengurangan stok dan pencatatan transaksi menggunakan `DB::transaction()` + `lockForUpdate()`.
- **Profil & Manajemen Akun**: Pembaruan profil mandiri tanpa eskalasi role, serta CRUD akun kasir/admin khusus oleh `admin`.

## Prasyarat

- PHP `>= 8.3` (ekstensi `pdo_mysql`, `mbstring`, `xml`, `ctype`, `json`)
- Composer
- MySQL / MariaDB
- Node.js & npm *(opsional, jika ingin build ulang aset Vite)*

## Instalasi dari GitHub

### 1. Clone Repository

```bash
git clone https://github.com/Denngrh/Kasir-Inventaris.git
cd Kasir-Inventaris
```

### 2. Install Dependensi

```bash
composer install
```

*(Opsional, untuk kompilasi aset frontend)*:

```bash
npm install
npm run build
```

### 3. Konfigurasi Environment (`.env`)

Salin file `.env.example` menjadi `.env`, lalu buat application key:

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database MySQL di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=Kasir-Inventaris
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat Database MySQL

Buat dua database di MySQL — satu untuk aplikasi dan satu khusus untuk pengujian otomatis:

```sql
CREATE DATABASE `Kasir-Inventaris`;
CREATE DATABASE `db_pos_testing`;
```

### 5. Migrasi & Seeder Data Awal

```bash
php artisan migrate --seed
```

Seeder akan membuat data awal berupa 2 akun default, 8 produk sampel (`BRG-001` s.d. `BRG-008`), dan 6 transaksi contoh.

| Peran | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@pos.local` | `password` |
| Kasir | `kasir@pos.local` | `password` |

### 6. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser dan akses `http://127.0.0.1:8000`.

---

## Pengujian Otomatis (PHPUnit)

Pengujian menggunakan database terpisah `db_pos_testing` dengan trait `RefreshDatabase` sehingga tidak memengaruhi data utama.

### 1. Siapkan `.env.testing`

Buat file `.env.testing` di root proyek sesuai kredensial MySQL lokal Anda (file ini diabaikan oleh Git):

```env
APP_ENV=testing
APP_KEY=base64:H/FkXx06JnM02Me91B1cumOT+VyMKtWX342PZNBC3V4=

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_pos_testing
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Jalankan Semua Tes

```bash
php artisan test
```

Output yang diharapkan: **14 passed (66 assertions)**.

### 3. Menjalankan Tes per Kategori

```bash
# Whitebox Testing (Unit — Diskon & PPN 11%)
php artisan test tests/Unit/WhiteboxTransactionServiceTest.php

# Blackbox Testing (Feature — Validasi Input Produk)
php artisan test tests/Feature/BlackboxProductValidationTest.php

# Greybox Testing (Feature — Checkout Atomik, Stok MySQL & Role 403)
php artisan test tests/Feature/GreyboxCheckoutIntegrationTest.php

# Feature Tambahan (Profil, Auto-Kode, CRUD Akun & Dashboard)
php artisan test tests/Feature/ProfileAndAutoCodeTest.php
```

### 4. Otomatisasi Pengujian (Git Hook & CI)

- **Git `pre-commit` Hook (Lokal):** aktifkan sekali agar setiap `git commit` otomatis menjalankan `php artisan test`:
  ```bash
  chmod +x .githooks/pre-commit
  git config core.hooksPath .githooks
  ```
- **GitHub Actions (CI):** workflow sudah tersedia di `.github/workflows/tests.yml` dan akan otomatis menjalankan seluruh suite pengujian dengan MySQL 8 setiap kali ada `push` atau `pull_request` ke branch `main`.

---

## Struktur Proyek Singkat

```text
app/
├── Http/
│   ├── Controllers/       # Auth, Dashboard, Product, Transaction, Profile, User
│   ├── Middleware/        # RoleMiddleware (pembatasan role admin/kasir)
│   └── Requests/          # FormRequest validasi produk, checkout, profil, user
├── Models/                # User, Product (auto-kode BRG-XXX), Transaction
└── Services/              # TransactionService (kalkulasi diskon, PPN & checkout)
database/
├── migrations/            # Skema tabel users, products, transactions
└── seeders/               # DatabaseSeeder (akun default, produk & transaksi sampel)
tests/
├── Unit/                  # WhiteboxTransactionServiceTest.php
└── Feature/               # Blackbox, Greybox, ProfileAndAutoCodeTest.php
docs/
├── Laporan_Kasir_Inventaris.pdf
└── Presentasi_Kasir_Inventaris.pptx
```
