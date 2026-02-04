# Peminjaman Alat - Laravel Filament v3

Aplikasi peminjaman alat inventaris sekolah/kantor sederhana yang dibangun menggunakan Laravel 11 dan Filament v3.

## Fitur Utama

- **Dashboard**: Ringkasan statistik (Total Barang, Peminjaman Aktif, Total Peminjam).
- **Master Data**:
  - Manajemen Level, User, Kategori, Ruang, dan Barang.
- **Transaksi**:
  - Peminjaman multi-barang (Repeater).
  - Validasi stok otomatis.
  - Fitur pengembalian satu klik.
- **RBAC (Role Based Access Control)**:
  - **Admin**: Akses penuh ke seluruh sistem.
  - **Petugas**: Akses terbatas hanya untuk Barang, Peminjam, dan Peminjaman.

## Kebutuhan Sistem

- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Node.js & NPM (untuk compile asset jika diperlukan)

## Cara Instalasi

Ikuti langkah-langkah berikut untuk menjalankan projek di lokal:

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd peminjaman-app-filament
   ```

2. **Instal Dependensi PHP**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env` dan sesuaikan pengaturan database Anda.
   ```bash
   cp .env.example .env
   ```
   Pastikan bagian berikut sesuai dengan database Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=peminjaman_app_filament
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi dan Seed Database**
   Langkah ini akan membuat tabel dan mengisi data awal (Level Admin/Petugas & Akun Admin Default).
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```

## Akses Aplikasi

Aplikasi dapat diakses melalui browser di: `http://localhost:8000/admin`

**Kredensial Default:**
- **Email**: `admin@admin.com`
- **Password**: `password`

## Lisensi

Aplikasi ini bersifat open-source dan berada di bawah lisensi [MIT](https://opensource.org/licenses/MIT).
