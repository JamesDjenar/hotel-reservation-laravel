<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('hotel:about', function () {
    $this->info('Hotel Reservation — Laravel 11');
})->purpose('Menampilkan informasi aplikasi reservasi hotel');
