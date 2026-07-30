<?php
use Illuminate\Support\Facades\Route; use Modules\Meetings\Controllers\MeetingController;
Route::middleware(['api','auth:sanctum','throttle:120,1'])->prefix('api/v1')->group(function():void{Route::get('meetings',[MeetingController::class,'index']);Route::post('meetings',[MeetingController::class,'store']);Route::get('meetings/{meeting}',[MeetingController::class,'show']);Route::patch('meetings/{meeting}',[MeetingController::class,'update']);Route::post('meetings/{meeting}/respond',[MeetingController::class,'respond']);});
