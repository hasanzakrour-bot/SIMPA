<?php

declare(strict_types=1);
namespace Modules\Negotiations\Controllers;
use App\Http\Controllers\Controller; use App\Support\ApiResponse; use Illuminate\Http\JsonResponse; use Illuminate\Http\Request; use Modules\Negotiations\Models\NegotiationThread; use Modules\Negotiations\Requests\StoreNegotiationMessageRequest; use Modules\Negotiations\Resources\NegotiationThreadResource; use Modules\Negotiations\Services\NegotiationService;
final class NegotiationController extends Controller { public function __construct(private readonly NegotiationService $service){} public function show(Request $request,NegotiationThread $thread): JsonResponse{$this->authorize('view',$thread);return ApiResponse::success(new NegotiationThreadResource($thread->load(['messages.sender','offer.project'])));} public function message(StoreNegotiationMessageRequest $request,NegotiationThread $thread): JsonResponse{$this->authorize('message',$thread);$this->service->addMessage($request->user(),$thread,$request->validated('body'));return ApiResponse::success(new NegotiationThreadResource($thread->fresh()->load(['messages.sender','offer.project'])),'Message sent.',201);} }
