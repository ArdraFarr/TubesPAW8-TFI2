<?php

use App\Http\Controllers\Api\UserApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WahanaApiController;


// REST API Modul Manajemen User Admin (GET only)
Route::get('/users', [UserApiController::class, 'index'])->name('api.users.index');
Route::get('/users/{id}', [UserApiController::class, 'show'])
    ->whereNumber('id')
    ->name('api.users.show');


Route::get('/wahana', [WahanaApiController::class, 'index']);
Route::get('/wahana/{id}', [WahanaApiController::class, 'show']);