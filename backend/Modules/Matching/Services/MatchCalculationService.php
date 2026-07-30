<?php

declare(strict_types=1);

namespace Modules\Matching\Services;

use App\Enums\AccountStatus;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\Matching\Enums\MatchAlgorithm;
use Modules\Matching\Events\HighMatchCalculated;
use Modules\Matching\Models\ProjectMatch;
use Modules\Startups\Enums\StartupStatus;
use Modules\Startups\Models\StartupProject;

final class MatchCalculationService
{
    public function __construct(
        private readonly MatchSettingsService $settingsService,
        private readonly ProjectMatchScorer $scorer,
    ) {
    }

    public function calculateForPair(StartupProject $project, User $investor): ProjectMatch
    {
        if ($project->status !== StartupStatus::PUBLISHED) {
            throw new DomainException('Only published projects can be matched.');
        }
        if (! $investor->hasRole('investor')) {
            throw new DomainException('The selected user is not an investor.');
        }

        $preference = InvestorPreference::query()
            ->where('user_id', $investor->id)
            ->with([
                'preferredCategories', 'excludedCategories', 'preferredLocations',
                'excludedLocations', 'preferredStages', 'preferredFundingTypes',
            ])
            ->first();

        if ($preference === null) {
            throw new DomainException('Investor preferences are required before matching.');
        }

        $project->loadMissing([
            'primaryCategory', 'categories', 'country', 'governorate', 'city',
            'fundingRequest', 'teamMembers',
        ]);
        $settings = $this->settingsService->keyed();
        $result = $this->scorer->score($project, $preference, $settings);
        $existing = ProjectMatch::query()
            ->where('startup_project_id', $project->id)
            ->where('investor_user_id', $investor->id)
            ->first();
        $previousScore = $existing?->score !== null ? (float) $existing->score : null;

        $match = DB::transaction(function () use ($project, $investor, $preference, $result): ProjectMatch {
            $match = ProjectMatch::query()->updateOrCreate(
                [
                    'startup_project_id' => $project->id,
                    'investor_user_id' => $investor->id,
                ],
                [
                    'investor_preference_id' => $preference->id,
                    'score' => $result['score'],
                    'is_eligible' => $result['eligible'],
                    'has_exclusions' => $result['exclusion_reasons'] !== [],
                    'exclusion_reasons' => $result['exclusion_reasons'],
                    'strengths' => $result['strengths'],
                    'weaknesses' => $result['weaknesses'],
                    'suggestions' => $result['suggestions'],
                    'algorithm_version' => MatchAlgorithm::WEIGHTED_V1,
                    'calculated_at' => now(),
                    'expires_at' => now()->addDays(7),
                ]
            );

            $match->details()->delete();
            $match->details()->createMany($result['details']);

            return $match->fresh([
                'details',
                'project.primaryCategory',
                'project.country',
                'project.fundingRequest',
                'investor.investorProfile',
            ]);
        });

        if ($match->is_eligible && (float) $match->score >= 85 && ($previousScore === null || $previousScore < 85)) {
            event(new HighMatchCalculated($match));
        }

        return $match;
    }

    public function calculateForInvestor(User $investor): int
    {
        $count = 0;
        StartupProject::query()
            ->where('status', StartupStatus::PUBLISHED->value)
            ->orderBy('id')
            ->chunkById(100, function ($projects) use ($investor, &$count): void {
                foreach ($projects as $project) {
                    $this->calculateForPair($project, $investor);
                    $count++;
                }
            });

        return $count;
    }

    public function calculateForProject(StartupProject $project): int
    {
        $count = 0;
        InvestorPreference::query()
            ->whereHas('user', function ($query): void {
                $query->where('status', AccountStatus::ACTIVE->value)
                    ->whereHas('roles', fn ($roleQuery) => $roleQuery->where('name', 'investor'));
            })
            ->with('user')
            ->orderBy('id')
            ->chunkById(100, function ($preferences) use ($project, &$count): void {
                foreach ($preferences as $preference) {
                    $this->calculateForPair($project, $preference->user);
                    $count++;
                }
            });

        return $count;
    }
}
