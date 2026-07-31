<?php

declare(strict_types=1);

namespace Modules\Startups\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Startups\Models\StartupProject;
use Modules\Startups\Requests\ReplaceFundingAllocationsRequest;
use Modules\Startups\Requests\ReplaceMilestonesRequest;
use Modules\Startups\Requests\StoreStartupProjectRequest;
use Modules\Startups\Requests\UpdateBusinessModelRequest;
use Modules\Startups\Requests\UpdateFundingRequest;
use Modules\Startups\Requests\UpdateMarketRequest;
use Modules\Startups\Requests\UpdateProblemSolutionRequest;
use Modules\Startups\Requests\UpdateStartupBasicRequest;
use Modules\Startups\Requests\UpdateTractionRequest;
use Modules\Startups\Resources\StartupProjectResource;
use Modules\Startups\Resources\StartupProjectSummaryResource;
use Modules\Startups\Services\StartupProjectService;

final class StartupProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', StartupProject::class);

        $query = StartupProject::query()
            ->where('owner_user_id', $request->user()->id)
            ->with(['primaryCategory', 'country', 'governorate', 'city', 'fundingRequest'])
            ->latest('updated_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $paginator = $query->paginate(min(max((int) $request->input('per_page', 15), 1), 50));

        return ApiResponse::success(
            StartupProjectSummaryResource::collection($paginator->getCollection()),
            'تم جلب مشاريعك.',
            200,
            [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ]
        );
    }

    public function store(StoreStartupProjectRequest $request, StartupProjectService $service): JsonResponse
    {
        $project = $service->createDraft($request->user(), $request->validated());

        return ApiResponse::success(
            new StartupProjectResource($project),
            'تم إنشاء مسودة المشروع.',
            201
        );
    }

    public function show(StartupProject $startupProject): JsonResponse
    {
        $this->authorize('view', $startupProject);

        return ApiResponse::success(
            new StartupProjectResource($startupProject->load([
                'owner:id,name,email', 'reviewer:id,name,email', 'primaryCategory', 'categories',
                'tags', 'country', 'governorate', 'city', 'milestones',
                'fundingRequest.allocations', 'documents', 'links', 'statusHistories.actor:id,name,email',
                'teamMembers.project', 'metrics', 'financials', 'competitors',
                'markets.country', 'markets.governorate', 'markets.city', 'partnerships', 'ownerships',
            ])),
            'تم جلب المشروع.'
        );
    }

    public function updateBasic(
        UpdateStartupBasicRequest $request,
        StartupProject $startupProject,
        StartupProjectService $service,
    ): JsonResponse {
        return ApiResponse::success(
            new StartupProjectResource($service->updateBasic($request->user(), $startupProject, $request->validated())),
            'تم حفظ المعلومات الأساسية.'
        );
    }

    public function updateProblemSolution(
        UpdateProblemSolutionRequest $request,
        StartupProject $startupProject,
        StartupProjectService $service,
    ): JsonResponse {
        return ApiResponse::success(
            new StartupProjectResource($service->updateProblemSolution($request->user(), $startupProject, $request->validated())),
            'تم حفظ المشكلة والحل.'
        );
    }

    public function updateMarket(
        UpdateMarketRequest $request,
        StartupProject $startupProject,
        StartupProjectService $service,
    ): JsonResponse {
        return ApiResponse::success(
            new StartupProjectResource($service->updateMarket($request->user(), $startupProject, $request->validated())),
            'تم حفظ بيانات السوق.'
        );
    }

    public function updateTraction(
        UpdateTractionRequest $request,
        StartupProject $startupProject,
        StartupProjectService $service,
    ): JsonResponse {
        return ApiResponse::success(
            new StartupProjectResource($service->updateTraction($request->user(), $startupProject, $request->validated())),
            'تم حفظ المرحلة ومؤشرات التقدم.'
        );
    }

    public function updateBusinessModel(
        UpdateBusinessModelRequest $request,
        StartupProject $startupProject,
        StartupProjectService $service,
    ): JsonResponse {
        return ApiResponse::success(
            new StartupProjectResource($service->updateBusinessModel($request->user(), $startupProject, $request->validated())),
            'تم حفظ نموذج العمل.'
        );
    }

    public function updateFunding(
        UpdateFundingRequest $request,
        StartupProject $startupProject,
        StartupProjectService $service,
    ): JsonResponse {
        return ApiResponse::success(
            new StartupProjectResource($service->updateFunding($request->user(), $startupProject, $request->validated())),
            'تم حفظ طلب الاستثمار.'
        );
    }

    public function replaceAllocations(
        ReplaceFundingAllocationsRequest $request,
        StartupProject $startupProject,
        StartupProjectService $service,
    ): JsonResponse {
        return ApiResponse::success(
            new StartupProjectResource($service->replaceAllocations(
                $request->user(),
                $startupProject,
                $request->validated('allocations')
            )),
            'تم حفظ توزيع استخدام الاستثمار.'
        );
    }

    public function replaceMilestones(
        ReplaceMilestonesRequest $request,
        StartupProject $startupProject,
        StartupProjectService $service,
    ): JsonResponse {
        return ApiResponse::success(
            new StartupProjectResource($service->replaceMilestones(
                $request->user(),
                $startupProject,
                $request->validated('milestones')
            )),
            'تم حفظ معالم المشروع.'
        );
    }

    public function submit(Request $request, StartupProject $startupProject, StartupProjectService $service): JsonResponse
    {
        $this->authorize('submit', $startupProject);

        return ApiResponse::success(
            new StartupProjectResource($service->submit($request->user(), $startupProject)),
            'تم إرسال المشروع للمراجعة.'
        );
    }

    public function destroy(Request $request, StartupProject $startupProject, StartupProjectService $service): JsonResponse
    {
        $this->authorize('delete', $startupProject);
        $service->deleteDraft($request->user(), $startupProject);

        return ApiResponse::success(null, 'تم حذف مسودة المشروع.');
    }
}
