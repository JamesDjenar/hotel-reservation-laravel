<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Buyer\BookingController as BuyerBookingController;
use App\Http\Controllers\Buyer\DashboardController as BuyerDashboard;
use App\Http\Controllers\Buyer\PaymentController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Staff\BookingStatusController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboard;
use App\Http\Controllers\Staff\PaymentVerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms/{room}', [HomeController::class, 'showRoom'])->name('rooms.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
        Route::resource('rooms', RoomController::class)->except(['show']);
        Route::get('/room-types', [RoomTypeController::class, 'index'])->name('room-types.index');
        Route::post('/room-types', [RoomTypeController::class, 'store'])->name('room-types.store');
        Route::put('/room-types/{room_type}', [RoomTypeController::class, 'update'])->name('room-types.update');
        Route::delete('/room-types/{room_type}', [RoomTypeController::class, 'destroy'])->name('room-types.destroy');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
        Route::get('/reports/csv', [ReportController::class, 'csv'])->name('reports.csv');
    });

    Route::prefix('staff')->name('staff.')->middleware('role:staff,admin')->group(function () {
        Route::get('/dashboard', StaffDashboard::class)->name('dashboard');
        Route::get('/payments', [PaymentVerificationController::class, 'index'])->name('payments.index');
        Route::patch('/payments/{payment}/verify', [PaymentVerificationController::class, 'verify'])->name('payments.verify');
        Route::patch('/payments/{payment}/reject', [PaymentVerificationController::class, 'reject'])->name('payments.reject');
        Route::patch('/bookings/{booking}/status', [BookingStatusController::class, 'update'])->name('bookings.status');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
        Route::get('/reports/csv', [ReportController::class, 'csv'])->name('reports.csv');
    });

    Route::prefix('buyer')->name('buyer.')->middleware('role:buyer')->group(function () {
        Route::get('/dashboard', BuyerDashboard::class)->name('dashboard');
        Route::get('/bookings', [BuyerBookingController::class, 'index'])->name('bookings.index');
        Route::get('/rooms/{room}/book', [BuyerBookingController::class, 'create'])->name('bookings.create');
        Route::post('/bookings', [BuyerBookingController::class, 'store'])->name('bookings.store');
        Route::get('/bookings/{booking}', [BuyerBookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/cancel', [BuyerBookingController::class, 'cancel'])->name('bookings.cancel');
        Route::post('/bookings/{booking}/payment-proof', [PaymentController::class, 'submit'])->name('payments.submit');
    });
});
