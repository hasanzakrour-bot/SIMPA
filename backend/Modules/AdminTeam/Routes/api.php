<?php

use Illuminate\Support\Facades\Route;
use Modules\AdminTeam\Controllers\AdminTeamMemberController;

Route::prefix('api/v1/admin/team')->middleware(['api', 'auth:sanctum', 'throttle:60,1'])->group(function (): void {
    Route::get('/', [AdminTeamMemberController::class, 'index']);
    Route::get('/options', [AdminTeamMemberController::class, 'options']);
    Route::post('/', [AdminTeamMemberController::class, 'store']);
    Route::patch('/{user}', [AdminTeamMemberController::class, 'update']);
});
