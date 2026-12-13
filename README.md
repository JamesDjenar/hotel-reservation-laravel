# Hotel Reservation System — Laravel 11

Aplikasi reservasi hotel untuk tugas Pemrograman Web Lanjut. Sistem memiliki tiga role: **Admin**, **Staff/Verifikator**, dan **Pembeli**.

## 1. Fitur yang tersedia

- Autentikasi login, logout, dan registrasi pembeli (scaffold autentikasi Laravel Breeze).
- Dashboard sesuai role dan pembatasan URL dengan middleware `role`.
- Admin mengelola kamar, foto kamar, tipe kamar, fasilitas, dan laporan.
- Pembeli melihat kamar, membuat reservasi, mengunggah bukti pembayaran, melihat riwayat, dan membatalkan reservasi yang belum dikonfirmasi.
- Staff memverifikasi/menolak bukti pembayaran, melakukan check-in, dan menyelesaikan reservasi.
- Alur status: `pending_payment → pending_verification → confirmed → checked_in → completed`; pembayaran dapat `rejected` dan pembeli dapat mengirim ulang bukti. Reservasi juga dapat `cancelled` sebelum dikonfirmasi.
- Filter laporan berdasarkan rentang tanggal/status dan unduh PDF atau CSV (dapat dibuka dengan Microsoft Excel).
- Upload foto kamar dan bukti pembayaran memakai Laravel Storage pada disk `public`.

> **Catatan pembayaran:** modul transaksi dalam paket ini menggunakan simulasi transfer bank/e-wallet dan verifikasi bukti oleh staff. Ini belum memanggil payment gateway sungguhan (misalnya Midtrans). Untuk transaksi uang nyata, integrasikan Snap/API gateway dan webhook resmi, serta jangan memperlakukan unggahan bukti sebagai konfirmasi otomatis.

## 2. Teknologi dan prasyarat

- PHP **8.2+** (extension umum Laravel: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`).
- Composer 2.x.
- MySQL/MariaDB (XAMPP atau Laragon) atau SQLite.
- Laravel Framework 11.x (PHP 8.2+). Paket PDF: `barryvdh/laravel-dompdf`.
- Node.js tidak wajib untuk menjalankan versi ini karena CSS telah tersedia di `public/css/app.css`.

**Catatan kompatibilitas Laravel 11:** `laravel/framework` dibatasi ke `^11.48` agar cocok dengan persyaratan versi Collision 8.x saat ini. `laravel/pail` dibatasi ke jalur `1.2.x` (`~1.2.7`) karena Pail `1.3.x` membutuhkan Illuminate 12/13. Laravel 11 membutuhkan PHP minimal 8.2.

## 3. Instalasi di Windows (XAMPP/Laragon)

1. Ekstrak folder project ke direktori web, misalnya `C:\laragon\www\hotel-reservation-laravel` atau folder kerja pilihan.
2. Buka terminal pada folder project.
3. Install dependency:

   ```bash
   composer install
   ```

4. Salin `.env.example` menjadi `.env` (Windows CMD: `copy .env.example .env`; PowerShell: `Copy-Item .env.example .env`).
5. Buat database MySQL bernama `hotel_reservation` melalui phpMyAdmin, lalu pastikan bagian DB pada `.env` sesuai:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hotel_reservation
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan perintah berikut:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

7. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

8. Buka `http://127.0.0.1:8000`.

**Untuk database SQLite:** ubah `DB_CONNECTION=sqlite`, buat file `database/database.sqlite`, kemudian jalankan migration dan seeder.

## 4. Akun login pengujian

Semua akun demo menggunakan password `password`.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@hotel.test` | `password` |
| Staff / Verifikator | `staff@hotel.test` | `password` |
| Pembeli | `buyer@hotel.test` | `password` |

Registrasi dari halaman publik selalu menghasilkan role `buyer`. Jangan mengizinkan pengunjung memilih role admin/staff dari formulir registrasi.

## 5. Alur pengujian demo

1. Login sebagai Admin → menu **Kelola Kamar** → tambah/edit kamar, foto, tipe, harga, kapasitas, dan fasilitas.
2. Logout, login sebagai Pembeli → pilih kamar di halaman Beranda → tentukan check-in/check-out dan jumlah tamu → buat reservasi.
3. Buka detail reservasi → gunakan informasi rekening demo → upload gambar bukti pembayaran.
4. Logout, login sebagai Staff → menu **Verifikasi** → buka bukti → klik Verifikasi atau Tolak.
5. Jika disetujui, status booking menjadi `confirmed`. Staff dapat mengubah menjadi `checked_in`, lalu `completed`.
6. Login sebagai Admin/Staff → buka laporan → filter tanggal/status → unduh PDF atau CSV.
7. Uji kepemilikan: buat dua akun pembeli. Coba buka URL detail booking milik akun pertama saat login dengan akun kedua. Sistem harus menjawab HTTP 403.

## 6. Struktur database / ERD

Lihat [`docs/ERD.md`](docs/ERD.md). Total tabel inti lebih dari enam, termasuk pivot Many-to-Many `amenity_room`.

## 7. Pemenuhan standar teknis

| Persyaratan | Implementasi |
|---|---|
| Minimal 6 tabel + relasi | `users`, `room_types`, `rooms`, `amenities`, `amenity_room`, `bookings`, `payments` |
| One-to-Many | User → bookings; RoomType → rooms; Room → bookings |
| Many-to-Many | Room ↔ Amenity melalui `amenity_room` |
| Migration dan Seeder | `database/migrations`, `DatabaseSeeder` |
| Eloquent + eager loading | `with()` pada dashboard, daftar kamar, booking, verifikasi, dan laporan |
| Soft Delete transaksi utama | `Booking` menggunakan trait `SoftDeletes` |
| Form Request | Login, kamar, tipe kamar, booking, bukti pembayaran, reject, update status, filter laporan |
| Service Class | `BookingService` memisahkan kalkulasi, pengecekan ketersediaan, dan proses booking |
| Blade inheritance | Semua halaman memakai `@extends('layouts.app')` |
| Auth starter kit | Struktur auth scaffold Laravel Breeze (Breeze dicantumkan pada `require-dev`) |
| Middleware role | `EnsureUserHasRole` alias `role` |
| Policies | `BookingPolicy` membatasi akses booking milik pembeli |
| DB transaction | Booking + payment awal; unggah bukti; verifikasi/penolakan; perubahan status |
| Storage upload | Foto kamar dan bukti pembayaran pada disk `public` |
| Laporan | Filter tanggal/status, PDF dan CSV/Excel |

## 8. Git dan pembagian modul

Contoh inisialisasi repository:

```bash
git init
git add .
git commit -m "chore: initial Laravel hotel reservation project"
git branch -M main
git remote add origin https://github.com/USERNAME/hotel-reservation-laravel.git
git push -u origin main
```

Pembagian modul yang disarankan untuk dua mahasiswa tercantum pada [`docs/MODUL.md`](docs/MODUL.md). Setiap anggota harus membuat commit atas pekerjaannya sendiri; jangan membuat commit atas nama anggota lain.

## 9. Perintah evaluasi

```bash
php artisan migrate:fresh --seed
php artisan route:list
php artisan test
```

`migrate:fresh --seed` menghapus seluruh data tabel terlebih dahulu. Gunakan hanya pada database pengujian.

## 10. Catatan teknis

- Folder `vendor/` dan `composer.lock` tidak disertakan di arsip agar ukuran project tetap ringan. Jalankan `composer install` setelah ekstrak; Composer akan menyelesaikan dependency yang sesuai dengan batas Laravel 11 di `composer.json`, lalu membuat `composer.lock`. Commit `composer.lock` yang terbentuk agar instalasi seluruh anggota kelompok konsisten.
- File `.env` tidak disertakan karena berisi konfigurasi lokal; salin dari `.env.example`.
- Bukti bayar dan gambar kamar disimpan di `storage/app/public`; jalankan `php artisan storage:link` agar bisa ditampilkan.
- Untuk deployment sungguhan, set `APP_DEBUG=false`, gunakan HTTPS, simpan kredensial rahasia di environment, validasi webhook payment gateway, dan tambahkan audit log.
