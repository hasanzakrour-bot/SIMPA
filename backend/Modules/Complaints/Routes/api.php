<?php
use Illuminate\Support\Facades\Route; use Modules\Complaints\Controllers\ComplaintController;
Route::middleware(['api','auth:sanctum','throttle:60,1'])->prefix('api/v1')->group(function():void{Route::get('complaints',[ComplaintController::class,'index']);Route::post('complaints',[ComplaintController::class,'store']);Route::get('complaints/{complaint}',[ComplaintController::class,'show']);Route::post('admin/complaints/{complaint}/review',[ComplaintController::class,'review']);});
