<?php

use App\Http\Controllers\LaundryController;
use Illuminate\Support\Facades\Route;

// Halaman Dashboard
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Resource Route Pesanan Laundry
Route::resource('pesanan', LaundryController::class)
    ->parameters(['pesanan' => 'id']);