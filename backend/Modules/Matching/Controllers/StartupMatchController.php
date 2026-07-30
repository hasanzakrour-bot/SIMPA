<?php

declare(strict_types=1);

namespace Modules\Matching\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Matching\Jobs\CalculateProjectMatchesJob;
use Modules\Matching\Models\ProjectMatch;
use Modules\Matching\Requests\BrowseMatchesRequest;
use Modules\Matching\Resources\ProjectMatchResource;
use Modules\Matching\Services\MatchQueryService;
use Modules\Startups\Models\StartupProject;

final class StartupMatchController extends Controller
{
    public function index(
        BrowseMatchesRequest $request,
        StartupProject $project,
        MatchQueryService $service
    ): JsonResponse {
        $this->authorize('viewAny', ProjectMatch::class);
        $this->authorizeOwnerOrAdmin($request, $project);

        $paginator = $service->forProject($project, $request->validated());

        return ApiResponse::success(
            ProjectMatchResource::collection(collect($paginator->items())),
            'تم جلب المستثمرين المتوافقين مع المشروع.',
            200,
            [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ]
        );
    }

    public function recalculate(Request $request, StartupProject $project): JsonResponse
    {
        abort_unless($request->user()->can('matches.recalculate'), 403);
        $this->authorizeOwnerOrAdmin($request, $project);

        CalculateProjectMatchesJob::dispatch((int) $project->id);

        return ApiResponse::success(
            ['queued' => true, 'startup_project_id' => $project->id],
            'تمت جدولة إعادة احتساب مستثمري المشروع.',
            202
        );
    }

    private function authorizeOwnerOrAdmin(Request $request, StartupProject $project): void
    {
        $allowed = (int) $project->owner_user_id === (int) $request->user()->id
            || $request->user()->hasAnyRole(['super_admin', 'reviewer']);
        abort_unless($allowed, 403);
    }
}
