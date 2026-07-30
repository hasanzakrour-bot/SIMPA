<?php

use Illuminate\Support\Facades\Route;
use Modules\Administration\Controllers\HealthController;

Route::prefix('api/v1')
    ->middleware('api')
    ->group(function (): void {
        Route::get('/health', HealthController::class)
            ->name('api.v1.health');
    });
