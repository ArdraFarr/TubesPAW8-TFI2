<?php

use App\Http\Controllers\Api\PromoApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Support\Facades\Route;

// REST API Modul Manajemen User Admin (GET only)
Route::get('/users', [UserApiController::class, 'index'])->name('api.users.index');
Route::get('/users/{id}', [UserApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.users.show');

// REST API Modul Tiket & Promo (GET only)
Route::get('/promo', [PromoApiController::class, 'index'])->name('api.promo.index');
Route::get('/promo/{id}', [PromoApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.promo.show');