<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Owner;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\VenueController;
use Illuminate\Support\Facades\Route;

// ---------------- Publik ----------------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lapangan', [VenueController::class, 'index'])->name('venues.index');
Route::get('/lapangan/{venue:slug}', [VenueController::class, 'show'])->name('venues.show');
Route::get('/courts/{court}/slots', [VenueController::class, 'slots'])->name('courts.slots');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/bantuan', [PageController::class, 'help'])->name('help');

// ---------------- Autentikasi ----------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect(auth()->user()->dashboardRoute());
    })->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

// ---------------- Pelanggan ----------------
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/akun', [BookingController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/riwayat-booking', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/lapangan/{venue:slug}/booking', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::get('/booking/{booking}/bayar', [BookingController::class, 'payForm'])->name('bookings.pay');
    Route::post('/booking/{booking}/bayar', [BookingController::class, 'pay'])->name('bookings.pay.store');
    Route::post('/booking/{booking}/batal', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/booking/{booking}/ulasan', [BookingController::class, 'review'])->name('bookings.review');
});

// ---------------- Pemilik Lapangan ----------------
Route::middleware(['auth', 'role:owner'])->prefix('pemilik')->name('owner.')->group(function () {
    Route::get('/', [Owner\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('venues', Owner\VenueController::class)->except(['show']);
    Route::post('venues/{venue}/courts', [Owner\CourtController::class, 'store'])->name('courts.store');
    Route::put('courts/{court}', [Owner\CourtController::class, 'update'])->name('courts.update');
    Route::delete('courts/{court}', [Owner\CourtController::class, 'destroy'])->name('courts.destroy');
    Route::get('bookings', [Owner\BookingController::class, 'index'])->name('bookings.index');
    Route::patch('bookings/{booking}/status', [Owner\BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::patch('bookings/{booking}/lunas', [Owner\BookingController::class, 'markPaid'])->name('bookings.paid');
    Route::get('laporan', [ReportController::class, 'owner'])->name('report');
});

// ---------------- Administrator ----------------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::post('users', [Admin\UserController::class, 'store'])->name('users.store');
    Route::patch('users/{user}/toggle', [Admin\UserController::class, 'toggle'])->name('users.toggle');
    Route::delete('users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::get('venues', [Admin\VenueController::class, 'index'])->name('venues.index');
    Route::patch('venues/{venue}/status', [Admin\VenueController::class, 'updateStatus'])->name('venues.status');
    Route::delete('venues/{venue}', [Admin\VenueController::class, 'destroy'])->name('venues.destroy');
    Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('laporan', [ReportController::class, 'admin'])->name('report');
});
