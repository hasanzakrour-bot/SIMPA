<?php
use Illuminate\Support\Facades\Route; use Modules\Negotiations\Controllers\NegotiationController;
Route::middleware(['api','auth:sanctum','throttle:120,1'])->prefix('api/v1')->group(function():void{Route::get('negotiations/{thread}',[NegotiationController::class,'show']);Route::post('negotiations/{thread}/messages',[NegotiationController::class,'message']);});
