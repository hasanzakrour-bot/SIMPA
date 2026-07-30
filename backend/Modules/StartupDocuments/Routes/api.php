<?php

use Illuminate\Support\Facades\Route;
use Modules\StartupDocuments\Controllers\StartupDocumentController;

Route::prefix('api/v1')
    ->middleware(['api', 'auth:sanctum', 'throttle:60,1'])
    ->group(function (): void {
        Route::get('/startups/{startupProject}/documents', [StartupDocumentController::class, 'index'])
            ->name('api.v1.startups.documents.index');
        Route::post('/startups/{startupProject}/documents', [StartupDocumentController::class, 'store'])
            ->name('api.v1.startups.documents.store');
        Route::get('/startup-documents/{startupDocument}/download', [StartupDocumentController::class, 'download'])
            ->name('api.v1.startups.documents.download');
        Route::delete('/startup-documents/{startupDocument}', [StartupDocumentController::class, 'destroy'])
            ->name('api.v1.startups.documents.destroy');
    });
