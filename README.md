# Kos Makmur

## Deskripsi Aplikasi

**Kos Makmur** adalah aplikasi web manajemen rumah kos berbasis Laravel untuk mengelola data tipe kamar, ketersediaan kamar, data penghuni, serta pencatatan tagihan dan pembayaran sewa bulanan. Aplikasi ini dilengkapi pembagian hak akses antara **Admin** dan **Petugas**.

## Fitur Utama

- **Autentikasi & Hak Akses Berbasis Role**
  - Login dan logout menggunakan Laravel UI (registrasi publik dinonaktifkan; akun dibuat melalui seeder).
  - Pembagian peran **Admin** (akses penuh termasuk CRUD master data dan hapus data) dan **Petugas** (akses operasional harian).
- **Dashboard Ringkasan**
  - Menampilkan jumlah kamar kosong, kamar terisi, jumlah tagihan belum bayar, total pemasukan bulan berjalan, serta daftar tagihan yang belum lunas.
- **Manajemen Tipe Kamar**
  - Mengelola daftar tipe kamar, harga sewa per bulan, dan fasilitas kamar.
- **Manajemen Kamar**
  - Mengelola nomor kamar, relasi tipe kamar, dan status kamar (`kosong` / `terisi`) yang otomatis tersinkronisasi saat penghuni masuk atau keluar.
- **Manajemen Penghuni**
  - Pencatatan penghuni baru (nama, no. HP, NIK, kamar, tanggal masuk), pembaruan data penghuni, serta proses keluar penghuni yang otomatis mengembalikan status kamar menjadi `kosong`.
- **Manajemen Pembayaran**
  - Pembuatan tagihan bulanan otomatis untuk seluruh penghuni aktif tanpa duplikat (`generate`), filter tagihan berdasarkan bulan, tahun, dan status (`belum` / `lunas`), serta pencatatan pelunasan tagihan.

## Cara Menjalankan Aplikasi

### Prasyarat

- PHP `^8.3`
- Composer
- Node.js & NPM (opsional, untuk build aset Vite)

### Langkah Instalasi

1. **Clone / masuk ke direktori proyek**
   ```bash
   cd kos
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Konfigurasi file `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Di Windows Command Prompt/PowerShell, gunakan `copy .env.example .env`)*

   Secara default, `.env.example` menggunakan **SQLite**. Pastikan file `database/database.sqlite` tersedia jika belum ada.

4. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```

5. **Install dan build aset frontend (opsional)**
   ```bash
   npm install
   npm run build
   ```

6. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```

7. **Akses aplikasi**
   Buka `http://localhost:8000` di browser dan login menggunakan akun demo hasil seeder:
   - **Admin**: `admin@kos.test` / `password`
   - **Petugas**: `petugas@kos.test` / `password`

## Teknologi yang Digunakan

- **Backend**: PHP `^8.3`, Laravel Framework `^13.17`, Laravel UI `^4.6`
- **Frontend**: Blade Template, Bootstrap 5 (`5.3.3` via CDN & `^5.2.3`), Vite `^8.0.0`, Sass, Tailwind CSS `^4.0.0`
- **Database**: SQLite (default pada `.env.example`)
- **Pengembangan & Pengujian**: PHPUnit `^12.5.12`, Laravel Pint `^1.27`, Laravel Pail `^1.2.5`, FakerPHP

## Nama Anggota Kelompok

1. Alfard Muhammad Mahardika - 10124167
2. Muhammad Fikry Nawfal Robbani - 10124176
