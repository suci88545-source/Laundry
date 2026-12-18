
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaundryController;
use App\Http\Controllers\Auth\LoginController;

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.submit');

});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Admin dan Owner boleh melihat daftar pesanan
    Route::get('/pesanan', [LaundryController::class, 'index'])
        ->name('pesanan.index');

    // Admin dan Owner boleh menambahkan pesanan
    Route::middleware('can:create-orders')->group(function () {

        Route::get('/pesanan/create', [LaundryController::class, 'create'])
            ->name('pesanan.create');

        Route::post('/pesanan', [LaundryController::class, 'store'])
            ->name('pesanan.store');

    });

    // Owner memiliki akses penuh untuk mengedit dan menghapus pesanan
    Route::middleware('can:manage-orders')->group(function () {

        Route::get('/pesanan/{id}/edit', [LaundryController::class, 'edit'])
            ->name('pesanan.edit');

        Route::put('/pesanan/{id}', [LaundryController::class, 'update'])
            ->name('pesanan.update');

        Route::delete('/pesanan/{id}', [LaundryController::class, 'destroy'])
            ->name('pesanan.destroy');

    });

    // Admin dan Owner boleh memperbarui status cucian
    Route::put('/pesanan/{id}/status', [LaundryController::class, 'updateStatus'])
        ->middleware('can:update-order-status')
        ->name('pesanan.status.update');

    // Admin dan Owner boleh melihat detail pesanan
    Route::get('/pesanan/{id}', [LaundryController::class, 'show'])
        ->name('pesanan.show');

});
