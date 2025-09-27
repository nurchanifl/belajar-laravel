<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\TentangDesaController;
use App\Http\Controllers\ProfileController;

Route::pattern('kegiatan', '[0-9]+');

/* ==================== HALAMAN PUBLIK ==================== */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-desa', [TentangDesaController::class, 'showPublic'])->name('tentang.public');    
Route::resource('kegiatan', KegiatanController::class)->only(['index','show']);

/* (Opsional) Dashboard Breeze default */
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/* ==================== HALAMAN ADMIN (BUTUH LOGIN) ==================== */
/* Prefix URL: /dashboard/..., Prefix nama: dashboard.* */
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    // INDEX ADMIN (pakai navbar dashboard)
    Route::get('kegiatan', [\App\Http\Controllers\KegiatanController::class, 'adminIndex'])
        ->name('kegiatan.index');

    // CRUD Kegiatan khusus admin (tanpa index & show)
    Route::resource('kegiatan', KegiatanController::class)
        ->except(['index','show'])
        ->names('kegiatan');

     // Tentang Desa (ADMIN)
    Route::get('tentang-desa',        [\App\Http\Controllers\TentangDesaController::class, 'show'])->name('tentang.show');
    Route::get('tentang-desa/edit',   [\App\Http\Controllers\TentangDesaController::class, 'edit'])->name('tentang.edit');
    Route::put('tentang-desa',        [\App\Http\Controllers\TentangDesaController::class, 'update'])->name('tentang.update');
});
/* ==================== PROFIL (BREEZE) ==================== */
/* Di luar prefix dashboard, tapi tetap butuh auth */
Route::middleware('auth')->group(function () {
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';