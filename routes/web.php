<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForecastController;
use App\Http\Controllers\PhotoAnalysisController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoutineController;
use App\Http\Controllers\SkinProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('home');

// Login Google (hanya untuk tamu)
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

// Area pengguna
Route::middleware(['auth', 'role:user'])->group(function () {

    // Hapus akun
    Route::delete('/akun', [AccountController::class, 'destroy'])->name('account.destroy');

    // Profil kulit (3 langkah)
    Route::prefix('profil-kulit')->name('skin-profile.')->group(function () {
        Route::get('/', [SkinProfileController::class, 'start'])->name('start');
        Route::get('/tipe', [SkinProfileController::class, 'type'])->name('type');
        Route::post('/tipe', [SkinProfileController::class, 'storeType'])->name('type.store');
        Route::get('/concern', [SkinProfileController::class, 'concern'])->name('concern');
        Route::post('/concern', [SkinProfileController::class, 'storeConcern'])->name('concern.store');
        Route::get('/kota', [SkinProfileController::class, 'city'])->name('city');
        Route::post('/kota', [SkinProfileController::class, 'storeCity'])->name('city.store');
    });

    // Halaman yang mewajibkan profil kulit lengkap
    Route::middleware('profile.complete')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/prakiraan', [ForecastController::class, 'index'])->name('forecast.index');

        // Analisis foto
        Route::get('/analisis-foto', [PhotoAnalysisController::class, 'create'])->name('photo.create');
        Route::post('/analisis-foto', [PhotoAnalysisController::class, 'store'])->name('photo.store');
        Route::get('/analisis-foto/hasil', [PhotoAnalysisController::class, 'show'])->name('photo.show');

        // Rekomendasi dan produk
        Route::get('/rekomendasi', [RoutineController::class, 'index'])->name('routine.index');
        Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
        Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');
    });
});

// Area admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';