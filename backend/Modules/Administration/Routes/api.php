<?php
use Illuminate\Support\Facades\Route;
use Modules\Administration\Controllers\AdminOperationsController;
use Modules\Administration\Controllers\HealthController;

Route::prefix('api/v1')->middleware('api')->group(function (): void {
    Route::get('/health', HealthController::class)->name('api.v1.health');
    Route::middleware(['auth:sanctum','throttle:60,1'])->get('/admin/operations/dashboard', [AdminOperationsController::class, 'dashboard']);
});
