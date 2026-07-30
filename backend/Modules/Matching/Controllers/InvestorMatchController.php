<?php

declare(strict_types=1);

namespace Modules\Matching\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Matching\Jobs\CalculateInvestorMatchesJob;
use Modules\Matching\Models\ProjectMatch;
use Modules\Matching\Requests\BrowseMatchesRequest;
use Modules\Matching\Resources\ProjectMatchResource;
use Modules\Matching\Services\MatchQueryService;

final class InvestorMatchController extends Controller
{
    public function index(BrowseMatchesRequest $request, MatchQueryService $service): JsonResponse
    {
        $this->authorize('viewAny', ProjectMatch::class);
        abort_unless($request->user()->hasRole('investor'), 403);

        $paginator = $service->forInvestor($request->user(), $request->validated());

        return ApiResponse::success(
            ProjectMatchResource::collection(collect($paginator->items())),
            'تم جلب المشاريع المتوافقة.',
            200,
            $this->paginationMeta($paginator)
        );
    }

    public function show(Request $request, ProjectMatch $match): JsonResponse
    {
        $this->authorize('view', $match);
        abort_unless((int) $match->investor_user_id === (int) $request->user()->id, 403);

        return ApiResponse::success(
            new ProjectMatchResource($match->load([
                'details', 'project.primaryCategory', 'project.country',
                'project.fundingRequest', 'investor.investorProfile',
            ])),
            'تم جلب تفاصيل المطابقة.'
        );
    }

    public function recalculate(Request $request): JsonResponse
    {
        abort_unless($request->user()->hasRole('investor'), 403);
        abort_unless($request->user()->can('matches.recalculate'), 403);

        CalculateInvestorMatchesJob::dispatch((int) $request->user()->id);

        return ApiResponse::success(
            ['queued' => true],
            'تمت جدولة إعادة احتساب المطابقات.',
            202
        );
    }

    private function paginationMeta($paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ];
    }
}
