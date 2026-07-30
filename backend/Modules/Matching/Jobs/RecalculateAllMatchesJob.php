<?php

declare(strict_types=1);

namespace Modules\Matching\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Startups\Enums\StartupStatus;
use Modules\Startups\Models\StartupProject;

final class RecalculateAllMatchesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public int $timeout = 300;

    public function __construct()
    {
    }

    public function handle(): void
    {
        StartupProject::query()
            ->where('status', StartupStatus::PUBLISHED->value)
            ->select('id')
            ->orderBy('id')
            ->chunkById(100, function ($projects): void {
                foreach ($projects as $project) {
                    CalculateProjectMatchesJob::dispatch((int) $project->id);
                }
            });
    }
}
