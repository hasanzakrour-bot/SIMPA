<?php

declare(strict_types=1);

namespace Modules\Profiles\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\Profiles\Models\InvestorProfile;
use Modules\Profiles\Models\StartupOwnerProfile;
use Modules\Profiles\Models\UserProfile;
use Modules\Profiles\Policies\InvestorProfilePolicy;
use Modules\Profiles\Policies\StartupOwnerProfilePolicy;
use Modules\Profiles\Policies\UserProfilePolicy;

final class ProfilesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(UserProfile::class, UserProfilePolicy::class);
        Gate::policy(StartupOwnerProfile::class, StartupOwnerProfilePolicy::class);
        Gate::policy(InvestorProfile::class, InvestorProfilePolicy::class);
    }
}
