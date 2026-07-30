<?php

declare(strict_types=1);

namespace Modules\Matching\Listeners;

use Modules\Matching\Jobs\CalculateProjectMatchesJob;
use Modules\Startups\Events\StartupProjectPublished;

final class QueueProjectMatchingAfterPublication
{
    public function handle(StartupProjectPublished $event): void
    {
        CalculateProjectMatchesJob::dispatch((int) $event->project->id);
    }
}
