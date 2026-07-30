<?php

declare(strict_types=1);

namespace Modules\Matching\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Modules\Matching\Jobs\CalculateInvestorMatchesJob;
use Modules\Matching\Jobs\CalculateProjectMatchesJob;
use Modules\Matching\Jobs\RecalculateAllMatchesJob;
use Modules\Matching\Models\ProjectMatch;
use Modules\Matching\Requests\AdminRecalculateMatchesRequest;
use Modules\Matching\Requests\BrowseMatchesRequest;
use Modules\Matching\Resources\ProjectMatchResource;
use Modules\Matching\Services\MatchQueryService;

final class AdminMatchController extends Controller
{
    public function index(BrowseMatchesRequest $request, MatchQueryService $service): JsonResponse
    {
        $this->authorize('viewAny', ProjectMatch::class);
        abort_unless($request->user()->hasAnyRole(['super_admin', 'reviewer']), 403);

        $paginator = $service->forAdministration($request->validated());

        return ApiResponse::success(
            ProjectMatchResource::collection(collect($paginator->items())),
            'تم جلب نتائج المطابقة.',
            200,
            [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ]
        );
    }

    public function recalculate(AdminRecalculateMatchesRequest $request): JsonResponse
    {
        $data = $request->validated();
        match ($data['scope']) {
            'project' => CalculateProjectMatchesJob::dispatch((int) $data['startup_project_id']),
            'investor' => CalculateInvestorMatchesJob::dispatch((int) $data['investor_user_id']),
            default => RecalculateAllMatchesJob::dispatch(),
        };

        return ApiResponse::success(
            ['queued' => true, 'scope' => $data['scope']],
            'تمت جدولة إعادة احتساب المطابقات.',
            202
        );
    }
}
