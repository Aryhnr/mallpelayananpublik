<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Visitor\HomeController;
use App\Http\Controllers\Visitor\KontakController;
use App\Http\Controllers\Visitor\SaranaController as VisitorSarana;
use App\Http\Controllers\Visitor\LayananController as VisitorLayanan;
use App\Http\Controllers\Visitor\PersyaratanController as VisitorPersyaratanController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\BidangController;
use App\Http\Controllers\Admin\InstansiController;
use App\Http\Controllers\Admin\LayananController as AdminLayanan;
use App\Http\Controllers\Admin\PersyaratanController;
use App\Http\Controllers\Admin\SaranaController as AdminSarana;
use App\Http\Controllers\Admin\KontenController;


// VISITOR ROUTES
Route::get('/', [HomeController::class, 'index'])->name('home');

// Layanan
Route::prefix('layanan')->name('layanan.')->group(function () {
    Route::get('/', [VisitorLayanan::class, 'index'])->name('index');
    Route::get('/{slug}', [VisitorLayanan::class, 'show'])->name('show');
});

// Sarana
Route::prefix('sarana')->name('sarana.')->group(function () {
    Route::get('/', [VisitorSarana::class, 'index'])->name('index');
    Route::get('/{slug}', [VisitorSarana::class, 'show'])->name('show');
});

// Kontak
Route::prefix('kontak')->name('kontak.')->group(function () {
    Route::get('/', [KontakController::class, 'index'])->name('index');
    Route::post('/', [KontakController::class, 'send'])->name('send');
});

// Persyaratan per layanan
Route::get('bidang/{bidang}/layanan/{layanan}/persyaratan', [VisitorPersyaratanController::class, 'show'])
    ->name('bidang.layanan.persyaratan');



// ADMIN ROUTES
Route::prefix('admin')->name('admin.')->group(function () {

    // Auth
    Route::get('/login', [AdminController::class, 'loginPage'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.action');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware(['admin'])->group(function () {

        // Dashboard & profile
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::post('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');

        // CRUD superadmin only
        Route::middleware('admin:super_admin')->group(function () {
            Route::resource('kelola-admin', AdminManagementController::class);
        });

        // Semua admin bisa akses resource lain
        Route::resource('bidang', BidangController::class);
        Route::resource('layanan', AdminLayanan::class);
        Route::resource('instansi', InstansiController::class);
        Route::resource('sarana', AdminSarana::class);
        Route::resource('persyaratan', PersyaratanController::class);
        Route::resource('konten', KontenController::class);
    });
});
