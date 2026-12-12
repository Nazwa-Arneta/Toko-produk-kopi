<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

/* ---------------------------- FRONTEND (publik) ---------------------------- */

Route::get('/', [FrontendController::class, 'beranda'])->name('beranda');
Route::get('/katalog', [FrontendController::class, 'katalog'])->name('katalog');
Route::get('/produk/{id}', [FrontendController::class, 'detail'])->whereNumber('id')->name('produk.detail');
Route::get('/tentang', [FrontendController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [FrontendController::class, 'kontak'])->name('kontak');

/* ------------- AUTH (tersembunyi: hanya diakses lewat ketik manual) --------- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/* ------------------------------ BACKEND (admin) ----------------------------- */
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // export-pdf harus didaftarkan SEBELUM resource agar tidak tertangkap {produk}
    Route::get('/produk/export-pdf', [ProdukController::class, 'exportPdf'])->name('produk.export-pdf');
    Route::resource('produk', ProdukController::class);

    Route::get('/aktivitas', [DashboardController::class, 'aktivitas'])->name('aktivitas');
});
Route::get('/fix-cache', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    return 'DONE';
});
Route::get('/cek-db', function () {
    try {
        $ada = \Illuminate\Support\Facades\Schema::hasTable('cache') ? 'ADA' : 'NGAK ADA';
        $db = \Illuminate\Support\Facades\DB::connection()->getDatabaseName();
        return "DB: $db | Tabel cache: $ada";
    } catch (\Throwable $e) {
        return 'ERROR DB: ' . $e->getMessage();
    }
});
