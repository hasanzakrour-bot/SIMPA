<?php

declare(strict_types=1);

namespace Modules\Startups\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Modules\Startups\Models\StartupProject;
use Modules\Startups\Requests\ReplaceStartupCompetitorsRequest;
use Modules\Startups\Requests\ReplaceStartupFinancialsRequest;
use Modules\Startups\Requests\ReplaceStartupMarketsRequest;
use Modules\Startups\Requests\ReplaceStartupMetricsRequest;
use Modules\Startups\Requests\ReplaceStartupOwnershipsRequest;
use Modules\Startups\Requests\ReplaceStartupPartnershipsRequest;
use Modules\Startups\Resources\StartupProjectResource;
use Modules\Startups\Services\StartupExtendedProfileService;
use Modules\Startups\Services\StartupOwnershipService;

final class StartupExtendedProfileController extends Controller
{
    public function metrics(ReplaceStartupMetricsRequest $request, StartupProject $startupProject, StartupExtendedProfileService $service): JsonResponse
    {
        $this->authorize('manageMetrics', $startupProject);
        return ApiResponse::success(new StartupProjectResource($service->replaceMetrics($request->user(), $startupProject, $request->validated('metrics'))), 'تم حفظ مؤشرات الأداء.');
    }
    public function financials(ReplaceStartupFinancialsRequest $request, StartupProject $startupProject, StartupExtendedProfileService $service): JsonResponse
    {
        $this->authorize('manageFinancials', $startupProject);
        return ApiResponse::success(new StartupProjectResource($service->replaceFinancials($request->user(), $startupProject, $request->validated('financials'))), 'تم حفظ البيانات المالية التفصيلية.');
    }
    public function competitors(ReplaceStartupCompetitorsRequest $request, StartupProject $startupProject, StartupExtendedProfileService $service): JsonResponse
    {
        $this->authorize('manageEcosystem', $startupProject);
        return ApiResponse::success(new StartupProjectResource($service->replaceCompetitors($request->user(), $startupProject, $request->validated('competitors'))), 'تم حفظ المنافسين.');
    }
    public function markets(ReplaceStartupMarketsRequest $request, StartupProject $startupProject, StartupExtendedProfileService $service): JsonResponse
    {
        $this->authorize('manageEcosystem', $startupProject);
        return ApiResponse::success(new StartupProjectResource($service->replaceMarkets($request->user(), $startupProject, $request->validated('markets'))), 'تم حفظ الأسواق المنظمة.');
    }
    public function partnerships(ReplaceStartupPartnershipsRequest $request, StartupProject $startupProject, StartupExtendedProfileService $service): JsonResponse
    {
        $this->authorize('manageEcosystem', $startupProject);
        return ApiResponse::success(new StartupProjectResource($service->replacePartnerships($request->user(), $startupProject, $request->validated('partnerships'))), 'تم حفظ الشراكات.');
    }
    public function ownerships(ReplaceStartupOwnershipsRequest $request, StartupProject $startupProject, StartupOwnershipService $service): JsonResponse
    {
        $this->authorize('manageOwnership', $startupProject);
        return ApiResponse::success(new StartupProjectResource($service->replace($request->user(), $startupProject, $request->validated('ownerships'))), 'تم حفظ هيكل الملكية.');
    }
}
