<?php

use Illuminate\Support\Facades\Route;
use Modules\Profiles\Controllers\ProfileController;

Route::prefix('api/v1/profile')
    ->middleware(['api', 'auth:sanctum', 'throttle:120,1'])
    ->group(function (): void {
        Route::get('/', [ProfileController::class, 'show'])->name('api.v1.profile.show');
        Route::patch('/', [ProfileController::class, 'update'])->name('api.v1.profile.update');

        Route::get('/startup-owner', [ProfileController::class, 'showStartupOwner'])
            ->name('api.v1.profile.startup-owner.show');
        Route::patch('/startup-owner', [ProfileController::class, 'updateStartupOwner'])
            ->name('api.v1.profile.startup-owner.update');

        Route::get('/investor', [ProfileController::class, 'showInvestor'])
            ->name('api.v1.profile.investor.show');
        Route::patch('/investor', [ProfileController::class, 'updateInvestor'])
            ->name('api.v1.profile.investor.update');
    });
