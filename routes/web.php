<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Portfolio Routes
Route::get('/portfolio', [App\Http\Controllers\PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{id}', [App\Http\Controllers\PortfolioController::class, 'show'])->name('portfolio.show');

// Blog Routes
Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

// Test Route
Route::get('/test', function () {
    return \Inertia\Inertia::render('SimpleTest');
});

// Auth Routes
Route::get('/login', [App\Http\Controllers\AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(App\Http\Middleware\AdminAuth::class)->group(function () {
    // Admin Dashboard
    Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');

    // Change Password
    Route::get('/change-password', [App\Http\Controllers\Admin\ChangePasswordController::class, 'index'])->name('change-password');
    Route::post('/change-password', [App\Http\Controllers\Admin\ChangePasswordController::class, 'update'])->name('change-password.update');

    // Portfolio Management
    Route::resource('portfolio', App\Http\Controllers\Admin\PortfolioController::class);

    // Blog Management
    Route::resource('blog', App\Http\Controllers\Admin\BlogController::class);

    // Service Management
    Route::resource('service', App\Http\Controllers\Admin\ServiceController::class);
});
