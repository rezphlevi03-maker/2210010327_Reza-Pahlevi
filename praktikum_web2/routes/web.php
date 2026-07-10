<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\FeedController;
use Illuminate\Support\Facades\Route;

// Rute untuk Halaman Login/Welcome
Route::get('/', [AuthController::class, 'loginView'])->name('auth.loginView');
Route::post('/', [AuthController::class, 'loginStore'])->name('auth.loginStore');

// Rute untuk Registrasi
Route::get('/register', [AuthController::class, 'registerView'])->name('auth.registerView');
Route::post('/register', [AuthController::class, 'registerStore'])->name('auth.registerStore');

// Rute untuk Autentikasi yang memerlukan login
Route::middleware(['auth'])->group(function() {
    
    // Dashboard & Profil
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/materi', [HomeController::class, 'materi'])->name('materi');
    Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // CRUD Data Mahasiswa
    Route::controller(MahasiswaController::class)->prefix('mahasiswa')->name('mahasiswa.')->group(function() {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/create', 'store')->name('store');
        Route::get('/show/{mahasiswa}', 'show')->name('show');
        Route::get('/{mahasiswa}/edit', 'edit')->name('edit');
        Route::put('/{mahasiswa}/edit', 'update')->name('update');
        Route::delete('/delete/{mahasiswa}', 'destroy')->name('delete');
    });

    // CRUD Data Nilai (Ditambahkan)
    Route::controller(NilaiController::class)->prefix('nilai')->name('nilai.')->group(function() {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/create', 'store')->name('store');
        Route::get('/show/{nilai}', 'show')->name('show');
        Route::get('/{nilai}/edit', 'edit')->name('edit');
        Route::put('/{nilai}/edit', 'update')->name('update');
        Route::delete('/delete/{nilai}', 'destroy')->name('delete');
    });

    // Feed Aktivitas
    Route::controller(FeedController::class)->prefix('feed')->name('feed.')->group(function() {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::delete('/{post}', 'destroy')->name('destroy');
        Route::post('/{post}/like', 'like')->name('like');
        Route::post('/{post}/comment', 'comment')->name('comment');
    });
});