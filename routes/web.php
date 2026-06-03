<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserDashboardController;

// Auth
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin only
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('barang', BarangController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::get('peminjam-list', function () {
        $peminjam = \App\Models\Peminjam::orderBy('nama_peminjam')->get();
        return view('admin.peminjam', compact('peminjam'));
    })->name('peminjam');
});

// User only
Route::middleware(['auth'])->group(function () {
    // Redirect old dashboard route to new peminjaman index
    Route::get('/dashboard', fn() => redirect()->route('user.peminjaman.index'))->name('user.dashboard');

    // View barang (read-only)
    Route::get('/barang', [BarangController::class, 'userIndex'])->name('user.barang.index');
    Route::get('/barang/{barang}', [BarangController::class, 'show'])->name('user.barang.show');

    // Peminjaman user
    Route::get('/peminjaman', [UserDashboardController::class, 'index'])->name('user.peminjaman.index');
    Route::get('/peminjaman/create', [UserDashboardController::class, 'create'])->name('user.peminjaman.create');
    Route::post('/peminjaman', [UserDashboardController::class, 'store'])->name('user.peminjaman.store');
    Route::get('/peminjaman/{peminjaman}', [UserDashboardController::class, 'show'])->name('user.peminjaman.show');
});
