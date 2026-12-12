<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\UserController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('locations', LocationController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('data-aset', AssetController::class)
    ->parameters(['data-aset' => 'asset'])
    ->names('assets');
    Route::resource('maintenances', MaintenanceController::class);
    Route::resource('users', UserController::class);

    // Route::resource nanti ditambah di sini saat bikin CRUD
    Route::resource('categories', CategoryController::class);
});