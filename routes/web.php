<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;

// Route Dashboard
Route::get('/', function () {
    return view('dashboard.index');
})->name('dashboard');

// Route Kategori (Dengan Nama Route)
Route::get('/kategori', function () {
    return view('kategori.index');
})->name('kategori.index'); // <- INI YANG DITAMBAHKAN

// Atau jika menggunakan Controller nanti:
// Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');