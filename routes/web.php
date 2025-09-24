<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

// Demo Routes
Route::get('/', [App\Http\Controllers\DemoController::class, 'index'])->name('demo');
Route::post('/demo/register', [App\Http\Controllers\DemoController::class, 'register'])->name('demo.register');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/users', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::post('/users/{user}/freeze', [AdminController::class, 'freezeUser'])->name('admin.users.freeze');
    Route::post('/users/{user}/reset-password', [AdminController::class, 'resetPassword'])->name('admin.users.reset-password');
    Route::post('/theme', [AdminController::class, 'updateTheme'])->name('admin.theme');
});

// Shop Owner Routes
Route::middleware(['auth', 'shop_owner', App\Http\Middleware\CheckUserStatus::class])->group(function () {
    Route::get('/shop/setup', [ShopController::class, 'setup'])->name('shop.setup');
    Route::post('/shop/setup', [ShopController::class, 'store']);
    Route::post('/user/theme', [DashboardController::class, 'updateTheme'])->name('user.theme');
    
    Route::middleware('shop.exists')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        Route::get('/profile', [ShopController::class, 'profile'])->name('shop.profile');
        Route::put('/profile', [ShopController::class, 'updateProfile']);
        
        Route::resource('products', ProductController::class);
        
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
        Route::get('/sales/{sale}/edit', [SaleController::class, 'edit'])->name('sales.edit');
        Route::put('/sales/{sale}', [SaleController::class, 'update'])->name('sales.update');
        Route::delete('/sales/{sale}', [SaleController::class, 'destroy'])->name('sales.destroy');
        Route::get('/reports', [SaleController::class, 'reports'])->name('sales.reports');
        Route::get('/profits', [SaleController::class, 'profits'])->name('sales.profits');
    });
});
