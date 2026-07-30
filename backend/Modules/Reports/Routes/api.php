<?php
use Illuminate\Support\Facades\Route; use Modules\Reports\Controllers\AdminReportController;
Route::middleware(['api','auth:sanctum','throttle:60,1'])->prefix('api/v1/admin/reports')->group(function():void{Route::get('/',[AdminReportController::class,'index']);Route::get('/export',[AdminReportController::class,'export']);});
