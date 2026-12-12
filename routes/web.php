<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriRuanganController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PersetujuanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// === Peminjaman (mahasiswa/dosen) ===
Route::middleware('auth')->group(function () {
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create/{ruangan}', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::patch('/peminjaman/{peminjaman}/batal', [PeminjamanController::class, 'batal'])->name('peminjaman.batal');
});

// === Master Data (admin) ===
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('ruangan', RuanganController::class)->except(['show']);
    Route::get('kategori', [KategoriRuanganController::class, 'index'])->name('kategori.index');
    Route::post('kategori', [KategoriRuanganController::class, 'store'])->name('kategori.store');
    Route::delete('kategori/{kategori}', [KategoriRuanganController::class, 'destroy'])->name('kategori.destroy');
});
Route::middleware('auth')->get('/katalog', [RuanganController::class, 'katalog'])->name('katalog');

// === Persetujuan (admin) ===
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('persetujuan', [PersetujuanController::class, 'index'])->name('persetujuan.index');
    Route::patch('persetujuan/{peminjaman}', [PersetujuanController::class, 'update'])->name('persetujuan.update');
});

require __DIR__.'/auth.php';