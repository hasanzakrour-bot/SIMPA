<?php

declare(strict_types=1);

namespace Modules\Matching\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Matching\Services\MatchCalculationService;
use Modules\Startups\Models\StartupProject;

final class CalculateProjectMatchesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;

    public function __construct(public readonly int $startupProjectId)
    {
    }

    public function handle(MatchCalculationService $service): void
    {
        $project = StartupProject::query()->findOrFail($this->startupProjectId);
        $service->calculateForProject($project);
    }
}
