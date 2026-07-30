<?php

declare(strict_types=1);

namespace Modules\Matching\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Matching\Events\HighMatchCalculated;
use Modules\Matching\Notifications\HighMatchFoundNotification;

final class NotifyInvestorOfHighMatch implements ShouldQueue
{

    public function handle(HighMatchCalculated $event): void
    {
        $match = $event->match->loadMissing('project', 'investor');
        $match->investor->notify(new HighMatchFoundNotification($match));
    }
}
