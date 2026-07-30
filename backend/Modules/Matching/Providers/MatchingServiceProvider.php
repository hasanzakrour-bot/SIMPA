<?php

declare(strict_types=1);

namespace Modules\Matching\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\Matching\Events\HighMatchCalculated;
use Modules\Matching\Listeners\NotifyInvestorOfHighMatch;
use Modules\Matching\Listeners\QueueProjectMatchingAfterPublication;
use Modules\Matching\Models\MatchSetting;
use Modules\Matching\Models\ProjectMatch;
use Modules\Matching\Observers\InvestorPreferenceObserver;
use Modules\Matching\Policies\MatchSettingPolicy;
use Modules\Matching\Policies\ProjectMatchPolicy;
use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\Startups\Events\StartupProjectPublished;

final class MatchingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(ProjectMatch::class, ProjectMatchPolicy::class);
        Gate::policy(MatchSetting::class, MatchSettingPolicy::class);
        Event::listen(HighMatchCalculated::class, NotifyInvestorOfHighMatch::class);
        Event::listen(StartupProjectPublished::class, QueueProjectMatchingAfterPublication::class);
        InvestorPreference::observe(InvestorPreferenceObserver::class);
    }
}
