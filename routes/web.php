<?php

use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\WahanaController as AdminWahanaController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\WahanaPublicController;
use Illuminate\Support\Facades\Route;

// Halaman Beranda Publik
Route::get('/', function () {
    return view('landing');
})->name('home');

// Halaman Publik Wahana & Fasilitas (Abdiel)
Route::get('/wahana', [WahanaPublicController::class, 'index'])->name('wahana.public');

// Halaman Publik Galeri Foto
Route::get('/galeri', [GalleryController::class, 'publicIndex'])->name('galeri.index');

// Halaman Publik Tiket & Promo
Route::get('/tiket-promo', [PromoController::class, 'index'])->name('tiket-promo');

// Autentikasi Admin
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area Terproteksi Admin CMS
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Wahana & Fasilitas (Abdiel)
    Route::resource('wahana', AdminWahanaController::class)->except(['show']);

    // Manajemen Galeri Foto
    Route::resource('galleries', GalleryController::class)->except(['show']);

    // Manajemen Tiket & Promo (Super Admin & Admin Konten)
    Route::resource('promo', AdminPromoController::class)->except(['show']);

    // Manajemen User Admin (Khusus Super Admin)
    Route::middleware('super_admin')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});