<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\UserAuthController;

// Halaman login
Route::get('login', [UserAuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [UserAuthController::class, 'login'])->name('user.login.submit');
Route::post('logout', [UserAuthController::class, 'logout'])->name('user.logout');

// Semua route tamu harus login
Route::middleware('auth')->group(function () {

    // Beranda tamu (listing)
    Route::get('beranda', [TamuController::class, 'beranda'])->name('tamu.beranda');

    // Tambah tamu
    Route::get('tamu/tambah', [TamuController::class, 'create'])->name('tamu.create');
    Route::post('tamu', [TamuController::class, 'store'])->name('tamu.store');

    // Ubah data tamu
    Route::get('tamu/{tamu}/edit', [TamuController::class, 'edit'])->name('tamu.edit');
    Route::put('tamu/{tamu}', [TamuController::class, 'update'])->name('tamu.update');

    // Hapus data tamu
    Route::delete('tamu/{tamu}', [TamuController::class, 'destroy'])->name('tamu.destroy');

    // Lihat detail tamu
    Route::get('tamu/{tamu}', [TamuController::class, 'show'])->name('tamu.show');

    // Perbarui status tamu (menunggu, meeting, selesai)
    Route::patch('tamu/{tamu}/status', [TamuController::class, 'perbaruiStatus'])->name('tamu.perbarui-status');

    // Ekspor data tamu
    Route::get('tamu-ekspor', [TamuController::class, 'ekspor'])->name('tamu.ekspor');
});

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});
