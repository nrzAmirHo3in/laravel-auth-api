<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailVerificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {
    // Auth routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::put('/profile/email', [AuthController::class, 'updateEmail']);

        // Email verification
        Route::prefix('email-verification')->group(function () {
            Route::post('/send', [EmailVerificationController::class, 'sendCode']);
            Route::post('/verify', [EmailVerificationController::class, 'verify']);
        });
    });
});
