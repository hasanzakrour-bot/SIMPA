<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Controllers\AuthController;

Route::prefix('api/v1/auth')
    ->middleware('api')
    ->group(function (): void {
        Route::post('/register', [AuthController::class, 'register'])
            ->middleware('throttle:10,1')
            ->name('api.v1.auth.register');

        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('api.v1.auth.login');

        Route::middleware('auth:sanctum')->group(function (): void {
            Route::get('/me', [AuthController::class, 'me'])
                ->name('api.v1.auth.me');
            Route::post('/logout', [AuthController::class, 'logout'])
                ->name('api.v1.auth.logout');
            Route::post('/logout-all', [AuthController::class, 'logoutAll'])
                ->name('api.v1.auth.logout-all');
        });
    });
