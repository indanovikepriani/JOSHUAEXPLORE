<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReviewController;


URL::forceScheme('https');

// Rute Halaman Utama & Halaman Statis
Route::get('/', [DestinationController::class, 'index'])->name('home');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');
Route::get('/adventure', [DestinationController::class, 'adventure'])->name('adventure');
Route::get('/review', [App\Http\Controllers\ReviewController::class, 'index'])->name('review.page');

// Rute Detail Destinasi
Route::get('/destination/{id}', [DestinationController::class, 'show'])->name('destination.show');

// --- RUTE AUTENTIKASI ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Proteksi Login untuk Akun User & Review
Route::middleware(['auth'])->group(function () {
    Route::post('/destination/{id}/review', [ReviewController::class, 'store'])->name('review.store');
    Route::get('/account', [AuthController::class, 'showAccount'])->name('account');
    Route::put('/account', [AuthController::class, 'updateAccount'])->name('account.update');
});

// Khusus Admin (Operasi CRUD)
Route::middleware(['auth', 'can:admin-access'])->group(function () {
    Route::post('/destination', [DestinationController::class, 'store'])->name('destination.store');
    Route::put('/destination/{id}', [DestinationController::class, 'update'])->name('destination.update');
    Route::delete('/destination/{id}', [DestinationController::class, 'destroy'])->name('destination.destroy');
    Route::post('/destination/{id}/guide', [DestinationController::class, 'storeGuide'])->name('admin.guide.store');
    Route::put('/admin/guide/{id}', [DestinationController::class, 'updateGuide'])->name('admin.guide.update');
    });