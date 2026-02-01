<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Auth\Controllers\AuthController;

// -------------------------------
// Authenticated Endpoints
// -------------------------------
Route::prefix('auth')->middleware(['authenticate_session', 'throttle:logout'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
});

