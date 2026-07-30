<?php

declare(strict_types=1);

namespace Modules\Matching\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Matching\Models\ProjectMatch;
use Modules\Startups\Models\StartupProject;

final class MatchQueryService
{
    public function forInvestor(User $investor, array $filters): LengthAwarePaginator
    {
        return $this->applyFilters(
            ProjectMatch::query()->where('investor_user_id', $investor->id),
            $filters
        )->with([
            'details', 'project.primaryCategory', 'project.country',
            'project.fundingRequest', 'investor.investorProfile',
        ])->paginate((int) ($filters['per_page'] ?? 15));
    }

    public function forProject(StartupProject $project, array $filters): LengthAwarePaginator
    {
        return $this->applyFilters(
            ProjectMatch::query()->where('startup_project_id', $project->id),
            $filters
        )->with([
            'details', 'project.primaryCategory', 'project.country',
            'project.fundingRequest', 'investor.investorProfile',
        ])->paginate((int) ($filters['per_page'] ?? 15));
    }

    public function forAdministration(array $filters): LengthAwarePaginator
    {
        $query = ProjectMatch::query();
        if (isset($filters['startup_project_id'])) {
            $query->where('startup_project_id', (int) $filters['startup_project_id']);
        }
        if (isset($filters['investor_user_id'])) {
            $query->where('investor_user_id', (int) $filters['investor_user_id']);
        }

        return $this->applyFilters($query, $filters)
            ->with([
                'details', 'project.primaryCategory', 'project.country',
                'project.fundingRequest', 'investor.investorProfile',
            ])
            ->paginate((int) ($filters['per_page'] ?? 20));
    }

    private function applyFilters($query, array $filters)
    {
        if (array_key_exists('eligible', $filters)) {
            $query->where('is_eligible', (bool) $filters['eligible']);
        }
        if (isset($filters['min_score'])) {
            $query->where('score', '>=', (float) $filters['min_score']);
        }
        if (isset($filters['max_score'])) {
            $query->where('score', '<=', (float) $filters['max_score']);
        }
        if (! empty($filters['algorithm_version'])) {
            $query->where('algorithm_version', (string) $filters['algorithm_version']);
        }

        $sort = (string) ($filters['sort'] ?? 'score');
        $direction = (string) ($filters['direction'] ?? 'desc');
        return $query->orderBy($sort, $direction);
    }
}
