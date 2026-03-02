<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profile Routes (untuk semua authenticated user)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.update.photo');
    Route::delete('/profile/photo', [ProfileController::class, 'removePhoto'])->name('profile.remove.photo');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update.password');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Aspirasi Management
    Route::get('/aspirasi', [AdminController::class, 'listAspirasi'])->name('admin.aspirasi');
    Route::get('/aspirasi/{id}', [AdminController::class, 'detailAspirasi'])->name('admin.aspirasi.detail');
    Route::post('/aspirasi/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.aspirasi.status');
    Route::post('/aspirasi/{id}/feedback', [AdminController::class, 'updateFeedback'])->name('admin.aspirasi.feedback');
    Route::post('/aspirasi/{id}/progres', [AdminController::class, 'addProgres'])->name('admin.aspirasi.progres');

    // Histori
    Route::get('/histori', [AdminController::class, 'histori'])->name('admin.histori');

    // Kategori Management
    Route::get('/kategori', [AdminController::class, 'kategoriIndex'])->name('admin.kategori');
    Route::post('/kategori', [AdminController::class, 'kategoriStore'])->name('admin.kategori.store');
    Route::put('/kategori/{id}', [AdminController::class, 'kategoriUpdate'])->name('admin.kategori.update');
    Route::delete('/kategori/{id}', [AdminController::class, 'kategoriDestroy'])->name('admin.kategori.destroy');

    // ========================================
    // SISWA MANAGEMENT (CRUD) - NEW!
    // ========================================
    Route::get('/siswa', [AdminController::class, 'siswaIndex'])->name('admin.siswa');
    Route::post('/siswa', [AdminController::class, 'siswaStore'])->name('admin.siswa.store');
    Route::put('/siswa/{id}', [AdminController::class, 'siswaUpdate'])->name('admin.siswa.update');
    Route::post('/siswa/{id}/reset-password', [AdminController::class, 'siswaResetPassword'])->name('admin.siswa.reset-password');
    Route::delete('/siswa/{id}', [AdminController::class, 'siswaDestroy'])->name('admin.siswa.destroy');
});

// Siswa Routes
Route::prefix('siswa')->middleware(['auth', 'siswa'])->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('siswa.dashboard');

    // Aspirasi
    Route::get('/aspirasi/create', [SiswaController::class, 'createAspirasi'])->name('siswa.aspirasi.create');
    Route::post('/aspirasi', [SiswaController::class, 'storeAspirasi'])->name('siswa.aspirasi.store');
    Route::get('/aspirasi', [SiswaController::class, 'listAspirasi'])->name('siswa.aspirasi');
    Route::get('/aspirasi/{id}', [SiswaController::class, 'detailAspirasi'])->name('siswa.aspirasi.detail');

    // Histori
    Route::get('/histori', [SiswaController::class, 'histori'])->name('siswa.histori');

    // Status Penyelesaian
    Route::get('/status', [SiswaController::class, 'statusPenyelesaian'])->name('siswa.status');

    Route::get('/admin/siswa/{id}/edit', [AdminController::class, 'edit'])->name('admin.siswa.edit');
    Route::get('/admin/siswa/{id}/reset-password', [AdminController::class, 'resetPassword'])->name('admin.siswa.reset-Password');
    Route::delete('/admin/siswa/{id}', [AdminController::class, 'destroy'])->name('admin.siswa.destroy');
});
