<?php

declare(strict_types=1);

namespace Modules\Verification\Listeners;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;
use Modules\Verification\Events\VerificationSubmitted;
use Modules\Verification\Notifications\VerificationSubmittedNotification;

final class NotifyReviewersOfVerificationSubmission implements ShouldQueue
{
    public function handle(VerificationSubmitted $event): void
    {
        $reviewers = User::query()
            ->role([UserRole::SUPER_ADMIN->value, UserRole::REVIEWER->value])
            ->get();

        Notification::send(
            $reviewers,
            new VerificationSubmittedNotification($event->verification)
        );
    }
}
