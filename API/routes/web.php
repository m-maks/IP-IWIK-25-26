<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminFranchisorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// *** ADMIN PANEL ***

// logowanie admina (bez middleware admin)
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login.form');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login');

    // REJESTRACJA ADMINA
    Route::get('/register', [AdminAuthController::class, 'showRegisterForm'])->name('admin.register.form');
    Route::post('/register',[AdminAuthController::class, 'register'])->name('admin.register');

});

// chronione tylko dla admina
Route::prefix('admin')
    ->middleware(['auth', 'admin']) // auth (web guard) + nasz middleware 'admin'
    ->group(function () {

        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // franchisors
        Route::get('/franchisors',        [AdminFranchisorController::class, 'index'])->name('admin.franchisors.index');
        Route::get('/franchisors/create', [AdminFranchisorController::class, 'create'])->name('admin.franchisors.create');
        Route::post('/franchisors',       [AdminFranchisorController::class, 'store'])->name('admin.franchisors.store');
    });
