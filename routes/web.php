<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman Publik (Tonton Video)
Route::get('/v/{slug}', [VideoController::class, 'watch'])->name('video.watch');

// Group Route Terproteksi (Hanya yang sudah Login)
Route::middleware(['auth', 'verified'])->group(function () {
    // Rute Dashboard & Video
    Route::get('/dashboard', [VideoController::class, 'index'])->name('dashboard');
    Route::get('/upload', [VideoController::class, 'create'])->name('video.upload');
    Route::post('/upload', [VideoController::class, 'store'])->name('video.store');
    Route::delete('/video/{id}', [VideoController::class, 'destroy'])->name('video.destroy');
    Route::patch('/video/{id}/toggle-privacy', [VideoController::class, 'togglePrivacy'])->name('video.toggle');
    Route::get('/video/{id}/download', [VideoController::class, 'download'])->name('video.download');
    
    // Rute Profil Bawaan Breeze (INI YANG BIKIN ERROR TADI)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';