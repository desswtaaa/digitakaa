<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('landing'); // halaman landing kamu
});

Route::middleware(['auth'])->group(function () {

    Route::get('/admin', function () {
        if (Auth::user()->role != 'admin') {
            abort(403);
        }
        return view('admin.dashboard');
    });

    Route::get('/siswa', function () {
        if (Auth::user()->role != 'user') {
            abort(403);
        }
        return view('siswa.dashboard');
    });

});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::prefix('admin')->group(function () {

        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('admin.dashboard');

        Route::get('/books', [AdminController::class, 'books'])
            ->name('admin.books');

        Route::get('/categories', [AdminController::class, 'categories'])
            ->name('admin.categories');

        Route::get('/peminjaman', [AdminController::class, 'peminjaman'])
            ->name('admin.peminjaman');

    });

    // ======================
    // 🔵 SISWA
    // ======================
    Route::prefix('siswa')->group(function () {

        Route::get('/dashboard', [SiswaController::class, 'index'])
            ->name('siswa.dashboard');

        Route::get('/pinjam', [SiswaController::class, 'pinjam'])
            ->name('siswa.pinjam');

        Route::get('/kembali', [SiswaController::class, 'kembali'])
            ->name('siswa.kembali');

        Route::get('/riwayat', [SiswaController::class, 'riwayat'])
            ->name('siswa.riwayat');

    });

require __DIR__.'/auth.php';
