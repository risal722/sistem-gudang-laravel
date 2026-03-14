<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::get('/', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('barang/create', [BarangController::class, 'create'])->name('barangs.create');
    Route::post('barang/store', [BarangController::class, 'store'])->name('barang.store');
    Route::get('barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('barang/{id}/edit', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('barang/{id}/delete', [BarangController::class, 'destroy'])->name('barang.destroy');

    Route::get('/barang/keluar', [BarangController::class, 'barangKeluarView'])->name('barang.keluar');
    Route::post('/barang/keluar', [BarangController::class, 'barangKeluarPost'])->name('barang.keluar.post');
});
