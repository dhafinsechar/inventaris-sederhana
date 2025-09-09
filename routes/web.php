<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\Admin\CategoryConrtoller;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\LoanController;
use App\Http\Middleware\IsLogin;

// Auth routes
Route::get('/login', [AuthController::class, 'loginView']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Routes setelah login dan role valid
Route::middleware(IsLogin::class)->group(function () {

    // ========== ADMIN ROUTES ==========

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Redirect sesuai role
    Route::get('/', function () {
        if (auth()->user()->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->hasRole('user')) {
            return redirect()->route('user.dashboard');
        } else {
            abort(403); // Role tidak dikenal
        }
    });

    // Image Upload
    Route::get('image-upload', [ImageController::class, 'index']);
    Route::post('image-upload', [ImageController::class, 'store'])->name('image.store');

    // Products CRUD
    Route::get('/products', [ProductController::class, 'index'])->name('pages.products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('pages.products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('pages.products.store');
    Route::get('/products/edit/{id}', [ProductController::class, 'edit'])->name('pages.products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('pages.products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('pages.products.destroy');

    // Users CRUD
    Route::get('/users', [UsersController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UsersController::class, 'create'])->name('users.create');
    Route::post('/users/store', [UsersController::class, 'store'])->name('users.store');
    Route::get('/users/edit/{id}', [UsersController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UsersController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UsersController::class, 'delete'])->name('users.destroy');

    // Categories CRUD
    Route::get('/categories', [CategoryConrtoller::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryConrtoller::class, 'create'])->name('categories.create');
    Route::post('/categories/store', [CategoryConrtoller::class, 'store'])->name('categories.store');
    Route::get('/categories/edit/{id}', [CategoryConrtoller::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategoryConrtoller::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryConrtoller::class, 'delete'])->name('categories.destroy');

    // ========== USER ROUTES ==========

    Route::middleware(['auth', 'isUser'])->group(function () {
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])->name('user.dashboard');
        Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
        Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
        Route::post('/loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');
        Route::get('/user/loans/products', [LoanController::class, 'availableProducts'])->name('loans.available');
        Route::get('/user/loans/products/{id}', [LoanController::class, 'show'])->name('loans.show');
        Route::get('/loans/detail/{id}', [LoanController::class, 'show'])->name('loans.show');
    });

    // ADMIN Loan Management
    Route::get('/admin/loans', [LoanController::class, 'adminIndex'])->name('admin.loans.index');
    Route::post('/admin/loans/{id}/approve', [LoanController::class, 'adminApprove'])->name('admin.loans.approve');
    Route::post('/admin/loans/{id}/return', [LoanController::class, 'adminReturn'])->name('admin.loans.return');
    Route::post('/admin/loans/{id}/cancel', [LoanController::class, 'adminCancel'])->name('admin.loans.cancel');
});
