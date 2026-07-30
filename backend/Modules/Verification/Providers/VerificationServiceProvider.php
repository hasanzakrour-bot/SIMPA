<?php

declare(strict_types=1);

namespace Modules\Verification\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\Verification\Events\VerificationReviewed;
use Modules\Verification\Events\VerificationSubmitted;
use Modules\Verification\Listeners\NotifyReviewersOfVerificationSubmission;
use Modules\Verification\Listeners\NotifyUserOfVerificationReview;
use Modules\Verification\Models\IdentityVerification;
use Modules\Verification\Models\VerificationDocument;
use Modules\Verification\Policies\IdentityVerificationPolicy;
use Modules\Verification\Policies\VerificationDocumentPolicy;

final class VerificationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(IdentityVerification::class, IdentityVerificationPolicy::class);
        Gate::policy(VerificationDocument::class, VerificationDocumentPolicy::class);

        Event::listen(VerificationSubmitted::class, NotifyReviewersOfVerificationSubmission::class);
        Event::listen(VerificationReviewed::class, NotifyUserOfVerificationReview::class);
    }
}
