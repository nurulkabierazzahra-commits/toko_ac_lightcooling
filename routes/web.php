
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;

// Rute untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Rute yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Rute halaman produk
    Route::get('/', [ProductController::class, 'index'])->name('products.index');

    Route::get('/products', [ProductController::class, 'index'])->name('products.list');

    Route::post('/products', [ProductController::class, 'store'])->name('products.store');

    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Rute Download PDF
    Route::get('/products/download-pdf', [ProductController::class, 'downloadPdf'])
        ->name('products.downloadPdf');


    // =================================
    // RUTE TRANSAKSI
    // =================================

    // Menampilkan riwayat transaksi
    Route::get('/transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');

    // Menampilkan halaman buat transaksi
    Route::get('/transactions/create', [TransactionController::class, 'create'])
        ->name('transactions.create');

    // Menyimpan transaksi
    Route::post('/transactions', [TransactionController::class, 'store'])
        ->name('transactions.store');

    Route::get('/transactions/download-pdf', [TransactionController::class, 'downloadHistoryPdf'])
        ->name('transactions.historyPdf');

    Route::get('/transactions/{transaction}/pdf', [TransactionController::class, 'downloadPdf'])
        ->name('transactions.pdf');


    // Rute Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
