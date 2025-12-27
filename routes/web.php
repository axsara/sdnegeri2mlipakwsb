<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FasilitasController;

// ===============================
// HALAMAN PUBLIK
// ===============================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/profile', 'pages.profile')->name('profile');
Route::view('/program', 'pages.program')->name('program');

Route::get('/fasilitas', [FasilitasController::class, 'public'])->name('fasilitas');


// Galeri publik
Route::get('/galeri', [GaleriController::class, 'public'])->name('galeri.public');

// Kontak pengunjung
Route::get('/kontak', [KontakController::class, 'create'])->name('kontak');
Route::post('/kontak/store', [KontakController::class, 'store'])->name('kontak.store');

// Berita publik

Route::get('/berita', [BeritaController::class, 'publicIndex'])->name('berita');
Route::get('/berita/{id}', [BeritaController::class, 'publicShow'])->name('berita.detail');


Route::get('/admin', function () {
    return Auth::check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
});


// ===============================
// HALAMAN ADMIN (WAJIB LOGIN)
// ===============================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Galeri Admin
    Route::resource('galeri', GaleriController::class)->names([
        'index'   => 'galeri.index',
        'create'  => 'galeri.create',
        'store'   => 'galeri.store',
        'edit'    => 'galeri.edit',
        'update'  => 'galeri.update',
        'destroy' => 'galeri.destroy',
    ]);

    // CRUD Berita Admin
    Route::resource('berita', BeritaController::class)->names([
        'index'   => 'berita.index',
        'create'  => 'berita.create',
        'store'   => 'berita.store',
        'edit'    => 'berita.edit',
        'update'  => 'berita.update',
        'destroy' => 'berita.destroy',
    ]);

    Route::resource('fasilitas', FasilitasController::class)->except(['show']);

    // Pesan Masuk
    Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
    Route::post('/kontak/{kontak}/balas', [KontakController::class, 'balas'])->name('kontak.balas');
    Route::delete('/kontak/{kontak}', [KontakController::class, 'destroy'])->name('kontak.destroy');
});



require __DIR__ . '/auth.php';
