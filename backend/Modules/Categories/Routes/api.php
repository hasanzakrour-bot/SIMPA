<?php

use Illuminate\Support\Facades\Route;
use Modules\Categories\Controllers\StartupCategoryController;

Route::get('api/v1/categories', [StartupCategoryController::class, 'index'])
    ->middleware(['api', 'throttle:120,1'])
    ->name('api.v1.categories.index');
