<?php

use Illuminate\Support\Facades\Route;
use Modules\Locations\Controllers\LocationController;

Route::prefix('api/v1/locations')
    ->middleware(['api', 'throttle:120,1'])
    ->group(function (): void {
        Route::get('/countries', [LocationController::class, 'countries'])
            ->name('api.v1.locations.countries');
        Route::get('/countries/{country}/governorates', [LocationController::class, 'governorates'])
            ->name('api.v1.locations.governorates');
        Route::get('/governorates/{governorate}/cities', [LocationController::class, 'cities'])
            ->name('api.v1.locations.cities');
    });
