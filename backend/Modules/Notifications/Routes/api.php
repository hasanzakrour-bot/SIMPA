<?php
use Illuminate\Support\Facades\Route; use Modules\Notifications\Controllers\NotificationController;
Route::middleware(['api','auth:sanctum','throttle:120,1'])->prefix('api/v1')->group(function():void{Route::get('notifications',[NotificationController::class,'index']);Route::post('notifications/{id}/read',[NotificationController::class,'read']);Route::post('notifications/read-all',[NotificationController::class,'readAll']);});
