<?php

declare(strict_types=1);

namespace Modules\Startups\Services;

use Modules\Startups\Models\StartupProject;

final class StartupCompletionCalculator
{
    public function calculate(StartupProject $project): int
    {
        $project->loadMissing(['fundingRequest.allocations']);

        $checks = [
            filled($project->name_ar) && filled($project->short_description) && $project->project_type !== null,
            $project->primary_category_id !== null,
            filled($project->problem_statement) && filled($project->problem_audience),
            filled($project->solution_description) && filled($project->value_proposition),
            $project->customer_type !== null && filled($project->target_audience),
            $project->stage !== null && $project->completion_percentage >= 0,
            $project->country_id !== null && $project->operating_scope !== null,
            filled($project->revenue_model) && filled($project->pricing_summary),
            $project->fundingRequest !== null,
            $project->fundingRequest !== null
                && round((float) $project->fundingRequest->allocations->sum('percentage'), 2) === 100.00,
        ];

        return count(array_filter($checks)) * 10;
    }
}
