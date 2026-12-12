<?php

feature/peminjaman
use App\Http\Controllers\PeminjamanController;

use App\Http\Controllers\KategoriRuanganController;
main
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

feature/peminjaman
// ANGGOTA 3: Peminjaman 
Route::middleware('auth')->group(function () {
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create/{ruangan}', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::patch('/peminjaman/{peminjaman}/batal', [PeminjamanController::class, 'batal'])->name('peminjaman.batal');
});

// ANGGOTA 2: Master Data
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('ruangan', RuanganController::class)->except(['show']);
    Route::get('kategori', [KategoriRuanganController::class, 'index'])->name('kategori.index');
    Route::post('kategori', [KategoriRuanganController::class, 'store'])->name('kategori.store');
    Route::delete('kategori/{kategori}', [KategoriRuanganController::class, 'destroy'])->name('kategori.destroy');
});
Route::middleware('auth')->get('/katalog', [RuanganController::class, 'katalog'])->name('katalog');
main

require __DIR__.'/auth.php';