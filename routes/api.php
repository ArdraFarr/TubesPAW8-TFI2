<?php

use App\Http\Controllers\Api\GalleryApiController;
use App\Http\Controllers\Api\PromoApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\WahanaApiController;
use Illuminate\Support\Facades\Route;

// REST API Modul Manajemen User Admin (GET only)
Route::get('/users', [UserApiController::class, 'index'])->name('api.users.index');
Route::get('/users/{id}', [UserApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.users.show');

// REST API Modul Galeri Foto (GET only)
Route::get('/galeri', [GalleryApiController::class, 'index'])->name('api.galeri.index');
Route::get('/galeri/{id}', [GalleryApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.galeri.show');

// REST API Modul Wahana & Fasilitas (GET only)
Route::get('/wahana', [WahanaApiController::class, 'index'])->name('api.wahana.index');
Route::get('/wahana/{id}', [WahanaApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.wahana.show');

// REST API Modul Tiket & Promo (GET only)
Route::get('/promo', [PromoApiController::class, 'index'])->name('api.promo.index');
Route::get('/promo/{id}', [PromoApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.promo.show');