<?php

use App\Http\Controllers\Api\GalleryApiController;
use App\Http\Controllers\Api\UserApiController;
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