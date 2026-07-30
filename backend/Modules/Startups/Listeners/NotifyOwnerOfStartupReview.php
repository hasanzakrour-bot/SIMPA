<?php

declare(strict_types=1);

namespace Modules\Startups\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Startups\Events\StartupProjectReviewed;
use Modules\Startups\Notifications\StartupReviewedNotification;

final class NotifyOwnerOfStartupReview implements ShouldQueue
{
    public function handle(StartupProjectReviewed $event): void
    {
        $event->project->owner->notify(new StartupReviewedNotification($event->project));
    }
}
