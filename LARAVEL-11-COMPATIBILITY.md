# Kompatibilitas Laravel 11

Project ini ditargetkan untuk Laravel Framework 11.x (rilis minor 11.48 atau lebih baru) dan PHP 8.2+.

- `laravel/framework`: `^11.48`
- `laravel/breeze`: `^2.3` (dapat memilih rilis 2.x yang mendukung Illuminate 11)
- `laravel/pail`: `~1.2.7` (membatasi ke seri 1.2.x; Pail 1.3.x tidak mendukung Laravel 11)
- `nunomaduro/collision`: `^8.1`
- `barryvdh/laravel-dompdf`: `^3.1` (mendukung Illuminate 11)

Struktur `bootstrap/app.php`, alias middleware, file `bootstrap/providers.php`, `artisan`, dan `public/index.php` memakai pola aplikasi Laravel 11.

Setelah `composer install` berhasil, jalankan `php artisan --version`. Hasil yang diharapkan adalah `Laravel Framework 11.x`.
