<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    AuthController,
    AdminController,
    CarController,
    DriverController,
    BookingController
};

/*
|--------------------------------------------------------------------------
| Web Routes - Carrent Luxury System
|--------------------------------------------------------------------------
*/

// --- 1. GUEST & AUTH ROUTES ---
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::controller(AuthController::class)->group(function () {
    Route::get('/login/{type}', 'showLoginForm')->name('login.form');
    Route::post('/login/{type}', 'login')->name('login.post');
    Route::get('/logout', 'logout')->name('logout');
});


// --- 2. CLIENT ROUTES (SESSION-BASED) ---
// TANPA middleware 'auth' agar Client (Session) tidak ditendang Satpam Laravel
Route::controller(BookingController::class)->group(function () {
    Route::get('/my-bookings', 'clientIndex')->name('client.bookings.index');
    Route::get('/booking/create/{car_id}', 'clientCreate')->name('client.booking.create');
    Route::post('/booking/store', 'clientStore')->name('client.booking.store');
});


// --- 3. ADMIN ROUTES (DATABASE-BASED) ---
// WAJIB middleware 'auth' karena Admin terdaftar di tabel users
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Manajemen Resources
    Route::resource('cars', CarController::class);
    Route::resource('drivers', DriverController::class);
    Route::resource('bookings', BookingController::class);

    // Fitur Khusus Admin
    Route::get('/returns', [BookingController::class, 'returns'])->name('returns.index');
    Route::post('/bookings/{id}/complete', [BookingController::class, 'complete'])->name('bookings.complete');
});
