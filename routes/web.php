<?php

use App\Http\Controllers\LaundryController;
use Illuminate\Support\Facades\Route;

// Halaman Dashboard
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Daftar Pesanan Laundry
Route::get('/pesanan', [LaundryController::class, 'index'])
    ->name('pesanan.index');

// Detail Pesanan Laundry
Route::get('/pesanan/{id}', [LaundryController::class, 'show'])
    ->name('pesanan.show');