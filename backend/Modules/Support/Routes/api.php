<?php

use Illuminate\Support\Facades\Route;
use Modules\Support\Controllers\SupportTicketController;

Route::prefix('api/v1/support/tickets')->middleware(['api', 'auth:sanctum', 'throttle:120,1'])->group(function (): void {
    Route::get('/', [SupportTicketController::class, 'index']);
    Route::post('/', [SupportTicketController::class, 'store']);
    Route::get('/{supportTicket}', [SupportTicketController::class, 'show']);
    Route::post('/{supportTicket}/messages', [SupportTicketController::class, 'message']);
});

Route::prefix('api/v1/admin/support/tickets')->middleware(['api', 'auth:sanctum', 'throttle:120,1'])->group(function (): void {
    Route::get('/', [SupportTicketController::class, 'adminIndex']);
    Route::patch('/{supportTicket}', [SupportTicketController::class, 'manage']);
    Route::post('/{supportTicket}/messages', [SupportTicketController::class, 'message']);
});
