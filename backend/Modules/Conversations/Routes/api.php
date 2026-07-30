<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Conversations\Controllers\BroadcastAuthorizationController;
use Modules\Conversations\Controllers\ConversationController;

Route::post('broadcasting/auth', BroadcastAuthorizationController::class)
    ->middleware(['api', 'auth:sanctum', 'throttle:120,1'])
    ->name('simpa.broadcasting.auth');

Route::middleware(['api', 'auth:sanctum', 'throttle:120,1'])
    ->prefix('api/v1')
    ->group(function (): void {
        Route::get('conversations', [ConversationController::class, 'index']);
        Route::post('conversations', [ConversationController::class, 'store']);
        Route::get('conversations/{conversation}', [ConversationController::class, 'show']);
        Route::post('conversations/{conversation}/messages', [ConversationController::class, 'message']);
        Route::post('conversations/{conversation}/read', [ConversationController::class, 'read']);
        Route::get('message-attachments/{attachment}/download', [ConversationController::class, 'attachment']);
    });
