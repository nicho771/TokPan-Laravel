<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
| File ini didaftarkan lewat bootstrap/app.php (grup middleware 'web').
| Guard 'admin' (terpisah dari guard 'web' milik member) dikonfigurasi
| di config/auth.php — lihat SRS §8 dan SDD §12.
|
| Isi route di bawah diaktifkan bertahap mengikuti Task Breakdown:
| baris yang di-comment baru boleh dibuka setelah controller terkait dibuat,
| supaya tidak memicu error saat route benar-benar diakses.
*/

Route::prefix('admin')->name('admin.')->group(function () {

    // Sementara: buka http://localhost/admin/ping untuk pastikan file ini ke-load.
    // Hapus route ini begitu route login admin (Fase 1) sudah aktif.
    Route::get('/ping', fn () => 'routes/admin.php berhasil dimuat')->name('ping');

    // ── Fase 1: buka setelah Admin model + Admin\Auth\LoginController dibuat ──
    // Route::middleware('guest:admin')->group(function () {
    //     Route::get('/login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'create'])->name('login');
    //     Route::post('/login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'store']);
    // });
    //
    // Route::middleware('auth:admin')->group(function () {
    //     Route::post('/logout', [App\Http\Controllers\Admin\Auth\LoginController::class, 'destroy'])->name('logout');
    //     Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    // });

    // ── Fase 2: buka setelah Category/Product controller admin dibuat ──
    // Route::middleware('auth:admin')->group(function () {
    //     Route::resource('kategori', App\Http\Controllers\Admin\CategoryController::class);
    //     Route::resource('produk', App\Http\Controllers\Admin\ProductController::class);
    // });
});