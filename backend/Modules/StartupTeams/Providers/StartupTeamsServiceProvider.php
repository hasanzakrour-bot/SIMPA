<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Modules\StartupTeams\Models\StartupTeamMember;
use Modules\StartupTeams\Policies\StartupTeamMemberPolicy;

final class StartupTeamsServiceProvider extends ServiceProvider
{
    public function boot(): void { Gate::policy(StartupTeamMember::class, StartupTeamMemberPolicy::class); }
}
