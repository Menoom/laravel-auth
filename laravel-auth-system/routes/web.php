<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\UserController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// OTP Verification Routes
Route::get('/verify-otp', [OtpController::class, 'showVerifyForm'])->name('otp.verify.form');
Route::post('/verify-otp', [OtpController::class, 'verifyOtp'])->name('otp.verify');
Route::post('/resend-otp', [OtpController::class, 'resendOtp'])->name('otp.resend');

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Role Selection (for users who haven't selected a role yet)
    Route::get('/select-role', [AuthController::class, 'showRoleSelection'])->name('role.select');
    Route::post('/select-role', [AuthController::class, 'selectRole']);
    
    // Dashboard (requires role selection)
    Route::middleware('role:user,manager,admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    });
    
    // Task Routes
    Route::middleware('role:user,manager,admin')->group(function () {
        Route::resource('tasks', TaskController::class);
        Route::put('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.update.status');
    });
    
    // Employee Routes (Manager and Admin only)
    Route::middleware('role:manager,admin')->group(function () {
        Route::resource('employees', EmployeeController::class);
    });
    
    // User Management Routes (Manager and Admin only)
    Route::middleware('role:manager,admin')->group(function () {
        Route::resource('users', UserController::class)->except(['create', 'store', 'destroy']);
        Route::post('/users/{user}/assign-role', [UserController::class, 'assignRole'])->name('users.assign.role');
    });
    
    // Admin Only Routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
        Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    });
});
