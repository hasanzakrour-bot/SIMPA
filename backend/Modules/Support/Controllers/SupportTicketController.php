<?php

declare(strict_types=1);

namespace Modules\Support\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Support\Models\SupportTicket;
use Modules\Support\Requests\ManageSupportTicketRequest;
use Modules\Support\Requests\StoreSupportMessageRequest;
use Modules\Support\Requests\StoreSupportTicketRequest;
use Modules\Support\Resources\SupportTicketResource;
use Modules\Support\Services\SupportTicketService;

final class SupportTicketController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = SupportTicket::query()
            ->where('requester_user_id', $request->user()->id)
            ->with(['assignee:id,name,email'])
            ->withCount('messages')
            ->latest('last_message_at');
        $paginator = $query->paginate(min(max((int) $request->input('per_page', 15), 1), 50));
        return ApiResponse::success(SupportTicketResource::collection($paginator->getCollection()), 'تم جلب طلبات الدعم.', 200, [
            'current_page' => $paginator->currentPage(), 'last_page' => $paginator->lastPage(), 'total' => $paginator->total(),
        ]);
    }

    public function store(StoreSupportTicketRequest $request, SupportTicketService $service): JsonResponse
    {
        return ApiResponse::success(new SupportTicketResource($service->create($request->user(), $request->validated())), 'تم إنشاء طلب الدعم.', 201);
    }

    public function show(Request $request, SupportTicket $supportTicket, SupportTicketService $service): JsonResponse
    {
        $this->authorize('view', $supportTicket);
        return ApiResponse::success(new SupportTicketResource($service->load($supportTicket, $request->user())), 'تم جلب طلب الدعم.');
    }

    public function message(StoreSupportMessageRequest $request, SupportTicket $supportTicket, SupportTicketService $service): JsonResponse
    {
        $this->authorize('reply', $supportTicket);
        return ApiResponse::success(new SupportTicketResource($service->addMessage($request->user(), $supportTicket, $request->validated())), 'تم إرسال الرسالة.', 201);
    }

    public function adminIndex(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('support.tickets.manage'), 403);
        $query = SupportTicket::query()->with(['requester:id,name,email', 'assignee:id,name,email'])->withCount('messages')->latest('last_message_at');
        foreach (['status', 'priority', 'category'] as $field) {
            if ($request->filled($field)) { $query->where($field, $request->string($field)->toString()); }
        }
        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(fn ($q) => $q->where('reference', 'like', "%{$search}%")->orWhere('subject', 'like', "%{$search}%"));
        }
        $paginator = $query->paginate(min(max((int) $request->input('per_page', 25), 1), 100));
        return ApiResponse::success(SupportTicketResource::collection($paginator->getCollection()), 'تم جلب صندوق الدعم.', 200, [
            'current_page' => $paginator->currentPage(), 'last_page' => $paginator->lastPage(), 'total' => $paginator->total(),
        ]);
    }

    public function manage(ManageSupportTicketRequest $request, SupportTicket $supportTicket, SupportTicketService $service): JsonResponse
    {
        $this->authorize('manage', $supportTicket);
        return ApiResponse::success(new SupportTicketResource($service->manage($supportTicket, $request->validated(), $request->user())), 'تم تحديث طلب الدعم.');
    }
}
