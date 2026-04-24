<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\SettingsController;

// ── Public Routes ─────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');

// ── Booking Routes ────────────────────────────────────────────
Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::post('/', [BookingController::class, 'store'])->name('store');
    Route::get('/confirmation/{booking}', [BookingController::class, 'confirmation'])->name('confirmation');
    Route::get('/availability', [BookingController::class, 'availability'])->name('availability');
    Route::get('/calendar-data', [BookingController::class, 'calendarData'])->name('calendar-data');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('my-bookings');
    Route::post('/my-bookings', [BookingController::class, 'searchBookings'])->name('search-bookings');
});

// ── Admin Routes ──────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [DashboardController::class, 'login'])->name('login');
    Route::post('/login', [DashboardController::class, 'loginPost'])->name('login.post');
    Route::post('/logout', [DashboardController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::prefix('bookings')->name('bookings.')->group(function () {
            Route::get('/', [AdminBookingController::class, 'index'])->name('index');
            Route::get('/{booking}', [AdminBookingController::class, 'show'])->name('show');
            Route::post('/{booking}/confirm', [AdminBookingController::class, 'confirm'])->name('confirm');
            Route::post('/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('cancel');
            Route::delete('/{booking}', [AdminBookingController::class, 'destroy'])->name('destroy');
        });

        Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});
