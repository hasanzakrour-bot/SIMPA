<?php

declare(strict_types=1);

namespace Modules\Startups\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Startups\Events\StartupProjectPublished;
use Modules\Startups\Notifications\StartupPublishedNotification;

final class NotifyOwnerOfStartupPublication implements ShouldQueue
{
    public function handle(StartupProjectPublished $event): void
    {
        $event->project->owner->notify(new StartupPublishedNotification($event->project));
    }
}
