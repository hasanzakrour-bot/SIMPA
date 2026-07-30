<?php

declare(strict_types=1);
namespace Modules\Notifications\Controllers;
use App\Http\Controllers\Controller; use App\Support\ApiResponse; use Illuminate\Http\JsonResponse; use Illuminate\Http\Request;
final class NotificationController extends Controller { public function index(Request $request): JsonResponse{$p=$request->user()->notifications()->paginate(min($request->integer('per_page',20),100));return ApiResponse::success($p->getCollection()->map(fn($n)=>['id'=>$n->id,'type'=>$n->type,'data'=>$n->data,'read_at'=>$n->read_at?->toISOString(),'created_at'=>$n->created_at?->toISOString()]),'Notifications loaded.',200,['current_page'=>$p->currentPage(),'last_page'=>$p->lastPage(),'total'=>$p->total(),'unread'=>$request->user()->unreadNotifications()->count()]);} public function read(Request $request,string $id): JsonResponse{$notification=$request->user()->notifications()->findOrFail($id);$notification->markAsRead();return ApiResponse::success(null,'Notification marked as read.');} public function readAll(Request $request): JsonResponse{$request->user()->unreadNotifications->markAsRead();return ApiResponse::success(null,'All notifications marked as read.');} }
