<?php

declare(strict_types=1);

namespace Modules\Startups\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\Startups\Events\StartupProjectPublished;
use Modules\Startups\Events\StartupProjectReviewed;
use Modules\Startups\Events\StartupProjectSubmitted;
use Modules\Startups\Listeners\NotifyOwnerOfStartupPublication;
use Modules\Startups\Listeners\NotifyOwnerOfStartupReview;
use Modules\Startups\Listeners\NotifyReviewersOfStartupSubmission;
use Modules\Startups\Models\StartupProject;
use Modules\Startups\Policies\StartupProjectPolicy;

final class StartupsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(StartupProject::class, StartupProjectPolicy::class);

        Event::listen(StartupProjectSubmitted::class, NotifyReviewersOfStartupSubmission::class);
        Event::listen(StartupProjectReviewed::class, NotifyOwnerOfStartupReview::class);
        Event::listen(StartupProjectPublished::class, NotifyOwnerOfStartupPublication::class);
    }
}
