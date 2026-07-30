<?php

declare(strict_types=1);

namespace Modules\Startups\Listeners;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Startups\Events\StartupProjectSubmitted;
use Modules\Startups\Notifications\StartupSubmittedNotification;

final class NotifyReviewersOfStartupSubmission implements ShouldQueue
{
    public function handle(StartupProjectSubmitted $event): void
    {
        User::role([UserRole::REVIEWER->value, UserRole::SUPER_ADMIN->value])
            ->each(fn (User $user) => $user->notify(new StartupSubmittedNotification($event->project)));
    }
}
