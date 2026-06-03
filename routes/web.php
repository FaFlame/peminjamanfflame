<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserDashboardController;

// auth/login dan logout
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin (cuma bisa diakses admin, ngeakses dashboard, data barang, data peminjaman, dan data peminjam)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('barang', BarangController::class); // otomatis buat route index, create, store, show, edit, update, destroy untuk barang
    Route::resource('peminjaman', PeminjamanController::class); // otomatis buat route index, create, store, show, edit, update, destroy untuk peminjaman
    Route::get('peminjam-list', function () {
        $peminjam = \App\Models\Peminjam::where('role', 'user')->orderBy('nama_peminjam')->get();
        return view('admin.peminjam', compact('peminjam'));
    })->name('peminjam');
});

// User (cuma bisa diakses user, ngeakses dashboard, katalog barang, dan peminjaman sendiri)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/barang', [BarangController::class, 'userIndex'])->name('user.barang.index');
    Route::get('/barang/{barang}', [BarangController::class, 'show'])->name('user.barang.show');
    Route::get('/peminjaman', [UserDashboardController::class, 'index'])->name('user.peminjaman.index');
    Route::get('/peminjaman/create', [UserDashboardController::class, 'create'])->name('user.peminjaman.create');
    Route::post('/peminjaman', [UserDashboardController::class, 'store'])->name('user.peminjaman.store');
    Route::get('/peminjaman/{peminjaman}', [UserDashboardController::class, 'show'])->name('user.peminjaman.show');
});
