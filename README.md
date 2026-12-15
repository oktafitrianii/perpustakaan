# SISTEM INFORMASI PERPUSTAKAAN UNIVERSITAS PRABUMULIH

**Perpustakaan Digital Universitas Prabumulih**

## 1. Deskripsi Proyek

Sistem Informasi Perpustakaan Universitas Prabumulih merupakan aplikasi berbasis web yang dibangun menggunakan framework Laravel dan database MySQL.

Aplikasi ini dirancang untuk membantu pengelolaan kegiatan perpustakaan, mulai dari pengelolaan data buku dan anggota, peminjaman, pengembalian, denda, pembayaran, hingga penyajian laporan.

## 2. Teknologi yang Digunakan

- Framework: Laravel 13
- Bahasa pemrograman: PHP 8.3
- Database: MySQL
- Frontend: Blade, HTML, CSS, JavaScript
- Build tool: Vite
- Package manager: Composer dan NPM

## 3. Fitur Aplikasi

### Admin
- Dashboard administrasi.
- Pengelolaan data buku.
- Pengelolaan kategori buku.
- Pengelolaan data anggota.
- Pengelolaan peminjaman dan pengembalian.
- Pengelolaan denda dan pembayaran.
- Pengelolaan penggantian buku.
- Notifikasi dan aktivitas sistem.
- Laporan perpustakaan.

### Anggota
- Registrasi dan login.
- Dashboard anggota.
- Katalog dan pencarian buku.
- Keranjang peminjaman.
- Pengajuan dan riwayat peminjaman.
- Informasi pengembalian.
- Informasi denda dan pembayaran.
- Pengajuan penggantian buku.
- Notifikasi.

### Pimpinan
- Dashboard pimpinan.
- Statistik perpustakaan.
- Laporan data buku.
- Laporan data anggota.
- Laporan peminjaman.
- Laporan pengembalian.
- Laporan denda.

## 4. Kebutuhan Sistem

Lingkungan pengembangan yang digunakan:

- PHP 8.3.33
- Composer 2.10.2
- Laravel 13.44.1
- MySQL
- Node.js 22.23.2
- NPM 10.9.8
- Web browser
- Laragon atau lingkungan server PHP dan MySQL yang kompatibel.

## 5. Cara Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/oktafitrianii/perpustakaan.git
   ```

2. Masuk ke folder proyek:

   ```bash
   cd perpustakaan
   ```

3. Instal dependensi PHP:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Buat database MySQL dengan nama:

   ```text
   perpustakaan_db
   ```

6. Sesuaikan konfigurasi database pada file `.env`.

7. Generate application key:

   ```bash
   php artisan key:generate
   ```

8. Jalankan migration dan seeder:

   ```bash
   php artisan migrate --seed
   ```

9. Instal dependensi frontend:

   ```powershell
   npm.cmd install
   ```

10. Build frontend:

    ```powershell
    npm.cmd run build
    ```

11. Buat symbolic link penyimpanan:

    ```bash
    php artisan storage:link
    ```

12. Jalankan aplikasi:

    ```bash
    php artisan serve
    ```

13. Buka aplikasi melalui browser:

    ```text
    http://127.0.0.1:8000
    ```

## 6. Konfigurasi Database

Sesuaikan pengaturan database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password MySQL dengan lingkungan masing-masing.

## 7. Akun Demo

Isi informasi akun demo sesuai akun yang tersedia pada database seeder.

| Role | Email | Password |
|---|---|---|
| Admin | admin@perpustakaan.ac.id | [Admin12345] |
| Pimpinan | pimpinan@perpustakaan.ac.id | [Pimpinan12345] |
| Anggota | [amelameliasetiawiza@gmail.com] | [anggotamael12345] |

Anggota juga dapat membuat akun melalui halaman registrasi aplikasi.

## 8. Catatan

- Pastikan database MySQL sudah aktif sebelum menjalankan aplikasi.
- Jangan membagikan file `.env` ke repository publik.
- Jangan memasukkan password, token, atau informasi rahasia ke dalam repository.
- Gunakan file `.env.example` sebagai contoh konfigurasi aplikasi.
- Pastikan migration dan seeder berhasil dijalankan sebelum menggunakan aplikasi.

## 9. Repository

GitHub: https://github.com/oktafitrianii/perpustakaan


## 10. Website yang sudah dihosting
https://perpustakaandigitall.gt.tc/
---

Sistem Informasi Perpustakaan Universitas Prabumulih
Proyek Mata Kuliah Pemrograman Web – Framework Laravel
