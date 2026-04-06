<?php

use App\Http\Controllers\AdminBukuController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LibraryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/data-buku', [LibraryController::class, 'buku'])->name('data.buku');
    Route::get('/peminjaman', [LibraryController::class, 'peminjaman'])->name('peminjaman');
    Route::post('/peminjaman', [LibraryController::class, 'store'])->name('peminjaman.store');
    Route::post('/peminjaman/{peminjaman}/kembali', [LibraryController::class, 'kembali'])->name('peminjaman.kembali');
    Route::get('/pengembalian', [LibraryController::class, 'pengembalian'])->name('pengembalian');
    Route::get('/laporan', [LibraryController::class, 'laporan'])->name('laporan');

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('/admin/buku', AdminBukuController::class, ['as' => 'admin']);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});