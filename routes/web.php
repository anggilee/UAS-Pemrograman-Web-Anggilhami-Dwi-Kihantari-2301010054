<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

// 1. Redirect awal: Buka website langsung ke Login
Route::get('/', function () { 
    return redirect()->route('login'); 
});

// 2. Guest Group (Akses sebelum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// 3. Auth Group (Akses setelah login)
Route::middleware('auth')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // --- USER AREA ---
    // Dashboard Utama User
    Route::get('/dashboard', [UserController::class, 'index'])->name('user.index');
    
    // Halaman Profile (ID Card) - INI YANG TADI KURANG
    Route::get('/profile', function () {
        return view('user.profile');
    })->name('user.profile');
    
    // --- ADMIN AREA ---
    // Dashboard Admin (Tabel Daftar Lagu)
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Form Tambah Lagu Baru
    Route::get('/admin/music/create', [AdminController::class, 'create'])->name('music.create');
    
    // Proses Simpan Lagu ke Database
    Route::post('/admin/music/store', [AdminController::class, 'store'])->name('music.store');
    
    // Fitur Hapus Lagu
    Route::delete('/admin/music/{id}', [AdminController::class, 'destroy'])->name('music.destroy');

    // Fitur Edit (Jika diperlukan)
    Route::get('/admin/music/{id}/edit', [AdminController::class, 'edit'])->name('music.edit');
    Route::put('/admin/music/{id}', [AdminController::class, 'update'])->name('music.update');
});