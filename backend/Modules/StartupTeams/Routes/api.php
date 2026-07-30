<?php

use Illuminate\Support\Facades\Route;
use Modules\StartupTeams\Controllers\StartupTeamInvitationController;

Route::prefix('api/v1/team-invitations')
    ->middleware(['api','auth:sanctum','throttle:60,1'])
    ->group(function (): void {
        Route::post('/{token}/accept', [StartupTeamInvitationController::class, 'accept'])
            ->where('token', '[A-Za-z0-9]{64}')
            ->name('api.v1.team-invitations.accept');
    });
