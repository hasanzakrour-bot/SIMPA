<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Policies;

use App\Models\User;
use Modules\StartupTeams\Models\StartupTeamMember;

final class StartupTeamMemberPolicy
{
    public function view(User $user, StartupTeamMember $member): bool
    {
        return $member->user_id === $user->id || $member->project->owner_user_id === $user->id || $user->can('startups.review');
    }
}
