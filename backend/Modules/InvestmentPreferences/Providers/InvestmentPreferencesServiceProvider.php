<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\InvestmentPreferences\Policies\InvestorPreferencePolicy;

final class InvestmentPreferencesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(InvestorPreference::class, InvestorPreferencePolicy::class);
    }
}
