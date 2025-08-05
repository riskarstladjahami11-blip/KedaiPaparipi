<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RatingController; // PASTIKAN INI ADA
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route Homepage
Route::get('/', [PageController::class, 'home'])->name('home');

// Route halaman About
Route::get('/about', [PageController::class, 'about'])->name('about');

// Route halaman Menu 
Route::get('/menu', [PageController::class, 'menu'])->name('menu');

// Route halaman Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

Route::post('/rating', [RatingController::class, 'store'])->name('rating.store');
Route::post('/rating/get-updated', [RatingController::class, 'getUpdatedRatings'])->name('rating.get-updated');
Route::get('/rating/menu-comments', [RatingController::class, 'getMenuComments'])->name('rating.menu-comments');

// Route halaman daftar meja (reservation)
Route::get('/reservation', [PageController::class, 'reservation'])->name('reservation');

// Route form pemesanan untuk meja tertentu
Route::get('/reservation/form/{id_meja}', [ReservationController::class, 'form'])->name('reservation.form');

// Route proses pemesanan (submit form)
Route::post('/pemesanan/store', [ReservationController::class, 'store'])->name('pemesanan.store');

// ========================================
// ROUTE ADMIN LOGIN
// ========================================

// Route utama admin - redirect ke login
Route::get('/nimad', function() {
    return redirect()->route('nimad.login');
});

// Route login admin (tidak perlu middleware)
Route::prefix('nimad')->name('nimad.')->group(function () {
    // Login routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // reCAPTCHA v2 testing routes (development only)
    Route::post('/test-recaptcha', [AuthController::class, 'testRecaptcha'])->name('test-recaptcha');
    
    // Session management routes (perlu middleware untuk keamanan)
    Route::middleware('admin.auth')->group(function () {
        Route::post('/extend-session', [AuthController::class, 'extendSession'])->name('extend-session');
        Route::get('/check-session', [AuthController::class, 'checkSession'])->name('check-session');
        Route::get('/admin-info', [AuthController::class, 'getAdminInfo'])->name('admin-info');
        Route::get('/login-stats', [AuthController::class, 'getLoginStats'])->name('login-stats');
    });
});

// ========================================
// ROUTE ADMIN NIMAD (PROTECTED)
// ========================================

Route::prefix('nimad')->name('nimad.')->middleware('admin.auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('index');
    
    // Pemesanan Management
    Route::prefix('pemesanan')->name('pemesanan.')->group(function () {
        Route::get('/', [AdminController::class, 'pemesananIndex'])->name('index');
        Route::get('/pending', [AdminController::class, 'pemesananPending'])->name('pending');
        Route::get('/disetujui', [AdminController::class, 'pemesananDisetujui'])->name('disetujui');
        Route::get('/ditolak', [AdminController::class, 'pemesananDitolak'])->name('ditolak');
        Route::get('/{id}', [AdminController::class, 'pemesananShow'])->name('show');
        Route::get('/{id}/approve', [AdminController::class, 'pemesananApprove'])->name('approve');
        Route::get('/{id}/reject', [AdminController::class, 'pemesananReject'])->name('reject');
        Route::delete('/{id}', [AdminController::class, 'pemesananDestroy'])->name('destroy');
        Route::get('/{id}/change-status/{status}', [AdminController::class, 'pemesananChangeStatus'])->name('change-status');
    });
    
    // Meja Management
    Route::prefix('meja')->name('meja.')->group(function () {
        Route::get('/', [AdminController::class, 'mejaIndex'])->name('index');
        Route::get('/create', [AdminController::class, 'mejaCreate'])->name('create');
        Route::post('/', [AdminController::class, 'mejaStore'])->name('store');
        Route::get('/{id}', [AdminController::class, 'mejaShow'])->name('show');
        Route::get('/{id}/edit', [AdminController::class, 'mejaEdit'])->name('edit');
        Route::put('/{id}', [AdminController::class, 'mejaUpdate'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'mejaDestroy'])->name('destroy');
    });
    
    // Menu Management
    Route::prefix('menu')->name('menu.')->group(function () {
        Route::get('/', [AdminController::class, 'menuIndex'])->name('index');
        Route::get('/create', [AdminController::class, 'menuCreate'])->name('create');
        Route::post('/', [AdminController::class, 'menuStore'])->name('store');
        Route::get('/kategori', [AdminController::class, 'menuKategori'])->name('kategori');
        Route::get('/{id}', [AdminController::class, 'menuShow'])->name('show');
        Route::get('/{id}/edit', [AdminController::class, 'menuEdit'])->name('edit');
        Route::put('/{id}', [AdminController::class, 'menuUpdate'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'menuDestroy'])->name('destroy');
    });
    
    // Rating Management
    Route::prefix('rating')->name('rating.')->group(function () {
        Route::get('/', [AdminController::class, 'ratingIndex'])->name('index');
        Route::post('/', [AdminController::class, 'ratingStore'])->name('store');
        Route::get('/{id}', [AdminController::class, 'ratingShow'])->name('show');
        Route::put('/{id}', [AdminController::class, 'ratingUpdate'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'ratingDestroy'])->name('destroy');
    });
    
    // Struk Management
    Route::prefix('struk')->name('struk.')->group(function () {
        Route::get('/', [AdminController::class, 'strukIndex'])->name('index');
        Route::get('/generate/{id_pemesanan}', [AdminController::class, 'strukGenerate'])->name('generate');
        Route::get('/{id}', [AdminController::class, 'strukShow'])->name('show');
        Route::delete('/{id}', [AdminController::class, 'strukDestroy'])->name('destroy');
    });
});