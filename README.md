# Manufacturing Backend (Laravel API)

## Deskripsi

Proyek ini adalah backend API untuk sistem **Manufacturing Management**.
Aplikasi ini dibuat menggunakan **Laravel 12** dengan autentikasi berbasis token menggunakan **Laravel Sanctum**.

---

## Fitur Utama

-   Autentikasi API menggunakan Laravel Sanctum
-   Role pengguna: `manager` dan `staff`
-   Modul PPIC dan Produksi
-   Rencana produksi, order produksi, dan log aktivitas produksi
-   Database sesuai dengan pedoman technical test

---

## Persyaratan Sistem

Sebelum menjalankan proyek, pastikan sudah terpasang:

-   PHP versi 8.2 atau lebih baru
-   Composer
-   MySQL atau MariaDB
-   Postman (untuk pengujian API)

---

## Cara Menjalankan Proyek

### 1. Clone Repository

```bash
git clone https://github.com/your-username/manufacturing-backend.git
cd manufacturing-backend
```

### 2. Install Dependency

```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi Database

Edit file `.env` dan sesuaikan dengan pengaturan database lokal Anda:

```env
DB_DATABASE=manufacturing_backend
DB_USERNAME=root
DB_PASSWORD=
```

---

## Opsi Setup Database

### Opsi 1 – Import File SQL

Sudah ada file SQL dari database yang siap pakai, jalankan perintah berikut:

```bash
db/manufacturing_backend.sql
```

### Opsi 2 – Gunakan Migrasi dan Seeder

Jika ingin membuat database dari awal, jalankan:

```bash
php artisan migrate --seed
```

Seeder akan membuat data awal berupa:

-   3 pengguna: Staff PPIC, Manager Produksi, dan Staff Produksi
-   Data contoh produk, rencana produksi, order produksi, dan log produksi
-   Token Sanctum untuk masing-masing pengguna

---

## Token API

Setelah menjalankan seeder, terminal akan menampilkan token Sanctum seperti berikut:

```
=== Sanctum Token Sample ===
Staff PPIC: 9yKfPpT7v2bDPzQ5...
Manager Produksi: RlAzP9cKsM4nGb8s...
Staff Produksi: XyYbLsY9f0ZrPa2H...
===========================
```

Gunakan token tersebut di Postman dengan menambahkan header:

```
Authorization: Bearer {TOKEN}
```

---

## Pengujian API Menggunakan Postman

File Postman Collection tersedia di folder:

```
postman/manufacturing_backend.postman_collection.json
```

Import file tersebut ke Postman untuk mencoba semua endpoint API yang sudah tersedia.

---

## Struktur Database Utama

Tabel utama dalam sistem ini:

-   users
-   products
-   production_plans
-   production_orders
-   production_logs

---

## Catatan Pengembang

Proyek ini berfokus pada bagian **backend (API)** dan seluruh fungsionalitas utama sudah dapat digunakan untuk integrasi dengan frontend.
Namun, bagian **frontend berbasis Vue.js** saat ini **masih dalam proses pengembangan** dan belum sepenuhnya selesai.

Kami mohon maaf atas keterlambatan tersebut, dan dengan hormat memohon **waktu tambahan** untuk menyelesaikan bagian frontend agar seluruh sistem dapat berjalan dengan sempurna sesuai harapan dan pedoman technical test.

---
