<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return redirect('/login');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/AddUSer', [AuthController::class, 'AddUser'])->name('AddUser'); 
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/pendataanBuku', [DashboardController::class, 'pendataanBuku'])->name('Book.pendataanBuku');
Route::get('/pendataan-buku', [BarangController::class, 'index'])->name('pendataanBuku');
Route::get('/laporan-buku', [BarangController::class, 'laporan'])->name('laporan.buku');
Route::patch('/peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');


// Dashboard (hanya jika login)
Route::middleware('auth')->group(function () {
    Route::get('/index', [DashboardController::class, 'index'])->name('index');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('/users', UserController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::resource('/barang', BarangController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('Book.peminjamanBuku');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
});
