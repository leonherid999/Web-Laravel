<?php

use Illuminate\Support\Facades\Route;

// 1. Route untuk Halaman Welcome (Utama)
Route::get('/', function () {
    return view('welcome');
});

// 2. Route untuk Halaman Katalog
Route::get('/katalog', function () {
    return view('katalog');
})->name('katalog');

// 3. Route untuk Halaman Partnership
Route::get('/partnership', function () {
    return view('partnership');
})->name('partnership');

Route::get('/partnership2', function () {
    return view('partnership2');
})->name('partnership2');