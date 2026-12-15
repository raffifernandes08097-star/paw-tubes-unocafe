# Uno Cafe POS — Sistem Informasi Point of Sale & Operasional Kafe

Aplikasi web **Point of Sale (POS)** dan manajemen operasional kafe berbasis **Laravel 13** dan **MySQL** yang dirancang khusus untuk digitalisasi pencatatan transaksi penjualan, pengendalian stok bahan baku, pencatatan pengeluaran operasional, serta pelaporan laba bersih pada **UMKM Uno Cafe** (Jakarta Selatan).

## Profil Mitra UMKM

* **Nama Usaha:** Uno Cafe

* **Bidang Usaha:** Food & Beverage (Es Krim dan Kopi)

* **Alamat:** Jl. Menteng Wadas Timur, RT.6/RW.9, Kel. Pasar Manggis, Kec. Setiabudi, Kota Jakarta Selatan, DKI Jakarta 12970

* **Tahun Berdiri:** 2021

* **Narasumber / Pemilik:** Bapak Prasetyo Kurnia Wibowo

## Tim Pengembang & Pembagian Modul

| No | Nama Mahasiswa | NIM | Modul & Tanggung Jawab | Branch Git | 
| ----- | ----- | ----- | ----- | ----- | 
| 1 | **Raffi Fernandes** | `102042530011` | **Modul 1:** Autentikasi, Layout Utama, Middleware Role & Manajemen Pengguna (`users`, `branches`) | `main` / `fitur-auth-users` | 
| 2 | **Grecia \[Nama Belakang\]** | `[NIM Grecia]` | **Modul 2:** Katalog Menu Publik & Manajemen Kategori (`categories`) | `fitur-katalog-kategori` | 
| 3 | **Raoul \[Nama Belakang\]** | `[NIM Raoul]` | **Modul 3:** Manajemen Produk Menu & Stok Bahan Baku (`menus`, `ingredients`) | `fitur-menu-stok` | 
| 4 | **Divia Ghiza Wilya** | `102042500007` | **Modul 4:** Kasir POS, Riwayat Transaksi & REST API (`transactions`, `transaction_details`) | `paw-tubes-unocafe-fitur-kasir-pos` | 
| 5 | **Muhammad Davi Alfarizi** | `102042500025` | **Modul 5:** Dashboard Pemilik, Laporan Keuangan & Pengeluaran (`expenses`) | `fitur-dashboard-pengeluaran` | 

## Fitur Utama Sistem

1. **Katalog Menu Publik (Tanpa Login):** Pengunjung dapat melihat daftar menu es krim dan kopi, memfilter berdasarkan kategori, serta memeriksa harga dan status ketersediaan menu.

2. **Autentikasi & Otorisasi Multi-Peran:** Pemisahan hak akses berbasis *middleware* (`EnsureUserHasRole`) untuk dua peran pengguna internal:

   * **Pemilik (`owner`):** Akses penuh ke seluruh fitur termasuk Dashboard Keuangan, Laporan Laba Bersih, Manajemen Pengguna, Kategori, Menu, Bahan Baku, Kasir POS, dan Pengeluaran.

   * **Staf Kasir (`staff`):** Fokus operasional harian meliputi Kasir POS, Riwayat Transaksi, Pembaruan Stok Bahan Baku, dan Pencatatan Pengeluaran.

3. **Kasir Point of Sale (POS):** Pembuatan pesanan cepat, kalkulasi total otomatis, pemilihan metode pembayaran (*Tunai*, *QRIS*, *Transfer*), dan penerbitan nomor faktur unik otomatis menggunakan transaksi basis data (`DB::transaction`).

4. **Manajemen Stok Bahan Baku & Peringatan Stok Menipis:** Pemantauan sisa bahan baku (`current_stock`) terhadap ambang batas minimum (`minimum_stock`).

5. **Dashboard Ringkasan & Laporan Keuangan:** Kalkulasi otomatis total omzet penjualan, total pengeluaran operasional/restok, laba bersih, serta halaman cetak laporan keuangan.

## Teknologi & Struktur Basis Data

* **Backend:** PHP 8.3+, Laravel Framework 13.x, Laravel Sanctum

* **Frontend:** Blade Templating Engine, Tailwind CSS

* **Database:** MySQL 8.0 (8 Tabel Relasional: `branches`, `users`, `categories`, `menus`, `ingredients`, `transactions`, `transaction_details`, `expenses`)

## Panduan Instalasi & Menjalankan di Localhost

Ikuti langkah-langkah berikut untuk menjalankan proyek ini pada komputer lokal (Laragon / XAMPP / PHP Built-in Server):

### 1. Clone Repositori

```
git clone https://github.com/raffifernandes08097-star/paw-tubes-unocafe.git
cd paw-tubes-unocafe

```

### 2. Instal Dependensi PHP & Frontend

```
composer install
npm install && npm run build

```

### 3. Konfigurasi File Environment (`.env`)

Salin file `.env.example` menjadi `.env`, lalu sesuaikan nama basis data MySQL Anda:

```
cp .env.example .env
php artisan key:generate

```

Pastikan pengaturan database pada file `.env` sesuai dengan MySQL lokal Anda:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=unocafe_pos
DB_USERNAME=root
DB_PASSWORD=

```

### 4. Migrasi Tabel & Seeding Data Awal

Jalankan migrasi dan *seeder* untuk membuat seluruh 8 tabel beserta data awal cabang, kategori, menu, bahan baku, dan akun demo:

```
php artisan migrate:fresh --seed
php artisan storage:link

```

### 5. Jalankan Server Lokal

```
php artisan serve

```

Buka peramban (*browser*) dan akses **`http://127.0.0.1:8000`**.

## Akun Demo Pengujian

| Peran Pengguna | Email | Kata Sandi | Hak Akses Utama | 
| ----- | ----- | ----- | ----- | 
| **Pemilik (Owner)** | `owner@unocafe.id` | `password` | Dashboard Keuangan, Laporan, Users, Kategori, Menu, Bahan Baku, Kasir, Pengeluaran | 
| **Staf Kasir (Staff)** | `staff@unocafe.id` | `password` | Kasir POS, Riwayat Transaksi, Stok Bahan Baku, Pencatatan Pengeluaran | 

*Disusun untuk memenuhi Tugas Besar Mata Kuliah Pengembangan Aplikasi Website — Program Studi Sistem Informasi, Universitas Telkom Kampus Jakarta (2026).*