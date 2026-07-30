<?php

use Illuminate\Support\Facades\Route;
use Modules\InvestmentPreferences\Controllers\InvestorPreferenceController;
use Modules\InvestmentPreferences\Controllers\InvestorPreferenceOptionController;

Route::prefix('api/v1/investor/preferences')
    ->middleware(['api', 'auth:sanctum', 'throttle:120,1'])
    ->group(function (): void {
        Route::get('/', [InvestorPreferenceController::class, 'show'])->name('api.v1.investor.preferences.show');
        Route::put('/', [InvestorPreferenceController::class, 'update'])->name('api.v1.investor.preferences.update');
        Route::get('/options', InvestorPreferenceOptionController::class)->name('api.v1.investor.preferences.options');
    });
