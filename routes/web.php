<?php

use Illuminate\Support\Facades\Route;

// Halaman Beranda Publik
Route::get('/', function () {
    return view('landing');
})->name('home');