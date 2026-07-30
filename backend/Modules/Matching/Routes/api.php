<?php

use Illuminate\Support\Facades\Route;
use Modules\Matching\Controllers\AdminMatchController;
use Modules\Matching\Controllers\AdminMatchSettingController;
use Modules\Matching\Controllers\InvestorMatchController;
use Modules\Matching\Controllers\StartupMatchController;

Route::middleware(['api', 'auth:sanctum', 'throttle:120,1'])->group(function (): void {
    Route::prefix('api/v1/investor/matches')->group(function (): void {
        Route::get('/', [InvestorMatchController::class, 'index'])->name('api.v1.investor.matches.index');
        Route::post('/recalculate', [InvestorMatchController::class, 'recalculate'])->name('api.v1.investor.matches.recalculate');
        Route::get('/{match}', [InvestorMatchController::class, 'show'])->name('api.v1.investor.matches.show');
    });

    Route::prefix('api/v1/startups/{project}/matches')->group(function (): void {
        Route::get('/', [StartupMatchController::class, 'index'])->name('api.v1.startups.matches.index');
        Route::post('/recalculate', [StartupMatchController::class, 'recalculate'])->name('api.v1.startups.matches.recalculate');
    });

    Route::prefix('api/v1/admin/matching')->group(function (): void {
        Route::get('/matches', [AdminMatchController::class, 'index'])->name('api.v1.admin.matching.matches.index');
        Route::post('/recalculate', [AdminMatchController::class, 'recalculate'])->name('api.v1.admin.matching.recalculate');
        Route::get('/settings', [AdminMatchSettingController::class, 'index'])->name('api.v1.admin.matching.settings.index');
        Route::put('/settings', [AdminMatchSettingController::class, 'update'])->name('api.v1.admin.matching.settings.update');
    });
});
