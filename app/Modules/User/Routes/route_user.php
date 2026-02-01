<?php

use Illuminate\Support\Facades\Route;
use App\Modules\User\Controllers\UserController;

// -------------------------------
// Public Endpoints (No Auth Required)
// -------------------------------
Route::prefix('users')->group(function () {
    // Account creation
    Route::post('register', [UserController::class, 'register'])->middleware('throttle:create-account');
    // Login
    Route::post('login', [UserController::class, 'login'])->middleware('throttle:login');
});

// -------------------------------
// Authenticated Endpoints
// -------------------------------
Route::prefix('users')->middleware(['authenticate_session', 'throttle:limit-api-auth'])->group(function () {
    // Update email
    Route::patch('email', [UserController::class, 'updateEmail']);
    // Change password
    Route::patch('password', [UserController::class, 'changePassword']);
    // Create admin (only authenticated users)
    Route::post('admin', [UserController::class, 'createAdmin'])->middleware('authorize_admin');
});
