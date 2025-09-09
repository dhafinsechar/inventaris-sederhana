<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\LoanController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\DashboardController;

// Route Login API (tanpa session)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Semua route di bawah ini butuh token login (auth:sanctum)
Route::middleware(['auth:sanctum'])->group(function () {

    // Cek role dan redirect dashboard
    Route::get('/dashboard', [DashboardController::class, 'dashboard']);

    // Hanya user biasa yang bisa akses pinjam barang
    Route::middleware('role:user')->group(function () {
        Route::get('/loans', [LoanController::class, 'index']);
        Route::post('/loans', [LoanController::class, 'store']);
        Route::post('/loans/{loan}/return', [LoanController::class, 'return']);
        Route::get('/loans/products', [LoanController::class, 'availableProducts']);
        Route::get('/loans/products/{id}', [LoanController::class, 'show']);
    });
});
