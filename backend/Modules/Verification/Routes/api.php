<?php

use Illuminate\Support\Facades\Route;
use Modules\Verification\Controllers\AdminVerificationController;
use Modules\Verification\Controllers\UserVerificationController;

Route::prefix('api/v1/verifications')
    ->middleware(['api', 'auth:sanctum', 'throttle:60,1'])
    ->group(function (): void {
        Route::get('/{type}', [UserVerificationController::class, 'show'])
            ->whereIn('type', ['identity', 'startup_owner', 'investor', 'organization'])
            ->name('api.v1.verifications.show');
        Route::post('/{type}/documents', [UserVerificationController::class, 'upload'])
            ->whereIn('type', ['identity', 'startup_owner', 'investor', 'organization'])
            ->name('api.v1.verifications.documents.upload');
        Route::post('/{type}/submit', [UserVerificationController::class, 'submit'])
            ->whereIn('type', ['identity', 'startup_owner', 'investor', 'organization'])
            ->name('api.v1.verifications.submit');
        Route::get('/documents/{document}/download', [UserVerificationController::class, 'download'])
            ->name('api.v1.verifications.documents.download');
        Route::delete('/documents/{document}', [UserVerificationController::class, 'destroy'])
            ->name('api.v1.verifications.documents.destroy');
    });

Route::prefix('api/v1/admin/verifications')
    ->middleware(['api', 'auth:sanctum', 'can:verifications.manage', 'throttle:120,1'])
    ->group(function (): void {
        Route::get('/', [AdminVerificationController::class, 'index'])
            ->name('api.v1.admin.verifications.index');
        Route::get('/{verification}', [AdminVerificationController::class, 'show'])
            ->name('api.v1.admin.verifications.show');
        Route::post('/{verification}/review', [AdminVerificationController::class, 'review'])
            ->name('api.v1.admin.verifications.review');
    });
