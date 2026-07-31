<?php

use Illuminate\Support\Facades\Route;
use Modules\Startups\Controllers\AdminStartupReviewController;
use Modules\Startups\Controllers\PublicStartupController;
use Modules\Startups\Controllers\StartupProjectController;
use Modules\Startups\Controllers\StartupProjectLinkController;
use Modules\Startups\Controllers\StartupExtendedProfileController;
use Modules\StartupTeams\Controllers\StartupTeamMemberController;

Route::prefix('api/v1/projects')
    ->middleware(['api', 'throttle:120,1'])
    ->group(function (): void {
        Route::get('/', [PublicStartupController::class, 'index'])->name('api.v1.projects.index');
        Route::get('/{slug}', [PublicStartupController::class, 'show'])->name('api.v1.projects.show');
    });

Route::prefix('api/v1/startups')
    ->middleware(['api', 'auth:sanctum', 'throttle:120,1'])
    ->group(function (): void {
        Route::get('/', [StartupProjectController::class, 'index'])->name('api.v1.startups.index');
        Route::post('/', [StartupProjectController::class, 'store'])->name('api.v1.startups.store');
        Route::get('/{startupProject}', [StartupProjectController::class, 'show'])->name('api.v1.startups.show');
        Route::patch('/{startupProject}/basic', [StartupProjectController::class, 'updateBasic'])
            ->name('api.v1.startups.basic.update');
        Route::patch('/{startupProject}/problem-solution', [StartupProjectController::class, 'updateProblemSolution'])
            ->name('api.v1.startups.problem-solution.update');
        Route::patch('/{startupProject}/market', [StartupProjectController::class, 'updateMarket'])
            ->name('api.v1.startups.market.update');
        Route::patch('/{startupProject}/traction', [StartupProjectController::class, 'updateTraction'])
            ->name('api.v1.startups.traction.update');
        Route::patch('/{startupProject}/business-model', [StartupProjectController::class, 'updateBusinessModel'])
            ->name('api.v1.startups.business-model.update');
        Route::put('/{startupProject}/funding', [StartupProjectController::class, 'updateFunding'])
            ->name('api.v1.startups.funding.update');
        Route::put('/{startupProject}/funding/allocations', [StartupProjectController::class, 'replaceAllocations'])
            ->name('api.v1.startups.funding.allocations.update');
        Route::put('/{startupProject}/milestones', [StartupProjectController::class, 'replaceMilestones'])
            ->name('api.v1.startups.milestones.update');
        Route::put('/{startupProject}/links', [StartupProjectLinkController::class, 'replace'])
            ->name('api.v1.startups.links.replace');
        Route::post('/{startupProject}/submit', [StartupProjectController::class, 'submit'])
            ->name('api.v1.startups.submit');
        Route::get('/{startupProject}/team', [StartupTeamMemberController::class, 'index'])->name('api.v1.startups.team.index');
        Route::post('/{startupProject}/team', [StartupTeamMemberController::class, 'store'])->name('api.v1.startups.team.store');
        Route::patch('/{startupProject}/team/{teamMember}', [StartupTeamMemberController::class, 'update'])->name('api.v1.startups.team.update');
        Route::delete('/{startupProject}/team/{teamMember}', [StartupTeamMemberController::class, 'destroy'])->name('api.v1.startups.team.destroy');
        Route::post('/{startupProject}/team/{teamMember}/resend-invitation', [StartupTeamMemberController::class, 'resend'])->name('api.v1.startups.team.resend');
        Route::put('/{startupProject}/metrics', [StartupExtendedProfileController::class, 'metrics'])->name('api.v1.startups.metrics.replace');
        Route::put('/{startupProject}/financials', [StartupExtendedProfileController::class, 'financials'])->name('api.v1.startups.financials.replace');
        Route::put('/{startupProject}/competitors', [StartupExtendedProfileController::class, 'competitors'])->name('api.v1.startups.competitors.replace');
        Route::put('/{startupProject}/markets', [StartupExtendedProfileController::class, 'markets'])->name('api.v1.startups.markets.replace');
        Route::put('/{startupProject}/partnerships', [StartupExtendedProfileController::class, 'partnerships'])->name('api.v1.startups.partnerships.replace');
        Route::put('/{startupProject}/ownerships', [StartupExtendedProfileController::class, 'ownerships'])->name('api.v1.startups.ownerships.replace');
        Route::delete('/{startupProject}', [StartupProjectController::class, 'destroy'])
            ->name('api.v1.startups.destroy');
    });

Route::prefix('api/v1/admin/startups')
    ->middleware(['api', 'auth:sanctum', 'throttle:120,1'])
    ->group(function (): void {
        Route::get('/review-queue', [AdminStartupReviewController::class, 'index'])
            ->name('api.v1.admin.startups.review-queue');
        Route::post('/{startupProject}/review', [AdminStartupReviewController::class, 'review'])
            ->name('api.v1.admin.startups.review');
        Route::post('/{startupProject}/publish', [AdminStartupReviewController::class, 'publish'])
            ->name('api.v1.admin.startups.publish');
    });
