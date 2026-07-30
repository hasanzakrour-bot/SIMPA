<?php

declare(strict_types=1);

namespace Modules\Startups\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Startups\Enums\StartupStatus;
use Modules\Startups\Models\StartupProject;
use Modules\Startups\Requests\ReviewStartupProjectRequest;
use Modules\Startups\Resources\StartupProjectResource;
use Modules\Startups\Resources\StartupProjectSummaryResource;
use Modules\Startups\Services\StartupProjectService;

final class AdminStartupReviewController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('startups.review'), 403);

        $query = StartupProject::query()
            ->where('status', $request->input('status', StartupStatus::PENDING_REVIEW->value))
            ->with(['owner:id,name,email', 'primaryCategory', 'country', 'fundingRequest'])
            ->oldest('submitted_at');

        $paginator = $query->paginate(min(max((int) $request->input('per_page', 15), 1), 50));

        return ApiResponse::success(
            StartupProjectSummaryResource::collection($paginator->getCollection()),
            'تم جلب قائمة مراجعة المشاريع.',
            200,
            [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ]
        );
    }

    public function review(
        ReviewStartupProjectRequest $request,
        StartupProject $startupProject,
        StartupProjectService $service,
    ): JsonResponse {
        return ApiResponse::success(
            new StartupProjectResource($service->review($request->user(), $startupProject, $request->validated())),
            'تم تسجيل قرار المراجعة.'
        );
    }

    public function publish(Request $request, StartupProject $startupProject, StartupProjectService $service): JsonResponse
    {
        $this->authorize('publish', $startupProject);

        return ApiResponse::success(
            new StartupProjectResource($service->publish($request->user(), $startupProject)),
            'تم نشر المشروع.'
        );
    }
}
