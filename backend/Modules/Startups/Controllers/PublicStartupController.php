<?php

declare(strict_types=1);

namespace Modules\Startups\Controllers;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Modules\Startups\Enums\StartupStatus;
use Modules\Startups\Models\StartupProject;
use Modules\Startups\Requests\BrowsePublishedStartupsRequest;
use Modules\Startups\Resources\StartupProjectResource;
use Modules\Startups\Resources\StartupProjectSummaryResource;

final class PublicStartupController extends Controller
{
    public function index(BrowsePublishedStartupsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $query = StartupProject::query()
            ->where('status', StartupStatus::PUBLISHED)
            ->with(['primaryCategory', 'country', 'governorate', 'city', 'fundingRequest']);

        $query->when($data['search'] ?? null, function ($query, string $search): void {
            $query->where(function ($query) use ($search): void {
                $query->where('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        });
        $query->when($data['category_id'] ?? null, fn ($query, $id) => $query
            ->whereHas('categories', fn ($categoryQuery) => $categoryQuery->whereKey($id)));
        $query->when($data['country_id'] ?? null, fn ($query, $id) => $query->where('country_id', $id));
        $query->when($data['stage'] ?? null, fn ($query, $stage) => $query->where('stage', $stage));
        $query->when($data['round_type'] ?? null, fn ($query, $round) => $query
            ->whereHas('fundingRequest', fn ($fundingQuery) => $fundingQuery->where('round_type', $round)));
        $query->when($data['min_amount'] ?? null, fn ($query, $amount) => $query
            ->whereHas('fundingRequest', fn ($fundingQuery) => $fundingQuery->where('amount_requested', '>=', $amount)));
        $query->when($data['max_amount'] ?? null, fn ($query, $amount) => $query
            ->whereHas('fundingRequest', fn ($fundingQuery) => $fundingQuery->where('amount_requested', '<=', $amount)));

        match ($data['sort'] ?? 'newest') {
            'oldest' => $query->oldest('published_at'),
            'amount_asc' => $query->orderBy(
                \Modules\Startups\Models\StartupFundingRequest::select('amount_requested')
                    ->whereColumn('startup_project_id', 'startup_projects.id')
                    ->limit(1)
            ),
            'amount_desc' => $query->orderByDesc(
                \Modules\Startups\Models\StartupFundingRequest::select('amount_requested')
                    ->whereColumn('startup_project_id', 'startup_projects.id')
                    ->limit(1)
            ),
            default => $query->latest('published_at'),
        };

        $paginator = $query->paginate($data['per_page'] ?? 15);

        return ApiResponse::success(
            StartupProjectSummaryResource::collection($paginator->getCollection()),
            'تم جلب المشاريع المنشورة.',
            200,
            [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ]
        );
    }

    public function show(string $slug): JsonResponse
    {
        $project = StartupProject::query()
            ->where('slug', $slug)
            ->where('status', StartupStatus::PUBLISHED)
            ->with([
                'primaryCategory', 'categories', 'tags', 'country', 'governorate', 'city',
                'milestones', 'fundingRequest.allocations',
                'teamMembers' => fn ($query) => $query->where('status', 'active'),
                'metrics' => fn ($query) => $query->where('is_public', true),
                'financials' => fn ($query) => $query->where('visibility', 'public'),
                'competitors' => fn ($query) => $query->where('is_public', true),
                'markets' => fn ($query) => $query->where('is_public', true)->with(['country','governorate','city']),
                'partnerships' => fn ($query) => $query->where('is_public', true),
                'documents' => fn ($query) => $query->where('privacy_level', 'public'),
                'links' => fn ($query) => $query->where('is_public', true),
            ])
            ->firstOrFail();

        return ApiResponse::success(new StartupProjectResource($project), 'تم جلب المشروع المنشور.');
    }
}
