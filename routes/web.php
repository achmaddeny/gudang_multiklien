<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\DashboardController;

// Arahkan root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman Tentang Kami
Route::get('/tentang-kami', function () {
    return view('welcome');
})->name('tentang.kami');

// Semua route setelah login
Route::middleware(['auth'])->group(function () {

    // ================================
    // DASHBOARD ADMIN & CLIENT
    // ================================
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('dashboard.admin');

    Route::get('/client/dashboard', [DashboardController::class, 'client'])
        ->name('dashboard.client');

    // ================================
    // ROUTE LAMA 
    // ================================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD Client
    Route::resource('clients', ClientController::class);

    // CRUD Barang
    Route::resource('barang', BarangController::class);

    // CRUD Barang Masuk
    Route::resource('barang_masuk', BarangMasukController::class);

    // CRUD Barang Keluar
    Route::resource('barang_keluar', BarangKeluarController::class);

    // CRUD Tagihan
    Route::resource('tagihan', TagihanController::class);
});

// Route bawaan Breeze/Fortify/Jetstream
require __DIR__.'/auth.php';
