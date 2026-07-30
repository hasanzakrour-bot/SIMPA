<?php

declare(strict_types=1);

namespace Modules\Verification\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Verification\Events\VerificationReviewed;
use Modules\Verification\Notifications\VerificationReviewedNotification;

final class NotifyUserOfVerificationReview implements ShouldQueue
{
    public function handle(VerificationReviewed $event): void
    {
        $event->verification->user->notify(
            new VerificationReviewedNotification($event->verification)
        );
    }
}
