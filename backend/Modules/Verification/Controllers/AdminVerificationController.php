<?php

declare(strict_types=1);

namespace Modules\Verification\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Verification\Models\IdentityVerification;
use Modules\Verification\Requests\ReviewVerificationRequest;
use Modules\Verification\Resources\IdentityVerificationResource;
use Modules\Verification\Services\VerificationService;

final class AdminVerificationController extends Controller
{
    public function __construct(private readonly VerificationService $verificationService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $query = IdentityVerification::query()
            ->with(['user:id,name,email', 'reviewer:id,name', 'documents'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')->toString()))
            ->orderByDesc('submitted_at');

        $paginator = $query->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return ApiResponse::success(
            IdentityVerificationResource::collection($paginator->getCollection()),
            'تم جلب طلبات التحقق.',
            200,
            [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ]
        );
    }

    public function show(IdentityVerification $verification): JsonResponse
    {
        $this->authorize('view', $verification);

        return ApiResponse::success(
            new IdentityVerificationResource($verification->load(['user', 'reviewer', 'documents'])),
            'تم جلب تفاصيل طلب التحقق.'
        );
    }

    public function review(
        ReviewVerificationRequest $request,
        IdentityVerification $verification,
    ): JsonResponse {
        $this->authorize('review', $verification);

        return ApiResponse::success(
            new IdentityVerificationResource(
                $this->verificationService->review($request->user(), $verification, $request->validated())
            ),
            'تمت مراجعة طلب التحقق.'
        );
    }
}
