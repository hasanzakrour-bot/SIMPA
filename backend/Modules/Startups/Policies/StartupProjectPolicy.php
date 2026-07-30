<?php

declare(strict_types=1);

namespace Modules\Startups\Policies;

use App\Models\User;
use Modules\StartupTeams\Enums\TeamMemberPermission;
use Modules\StartupTeams\Enums\TeamMemberStatus;
use Modules\StartupTeams\Models\StartupTeamMember;
use Modules\Startups\Enums\StartupStatus;
use Modules\Startups\Models\StartupProject;

final class StartupProjectPolicy
{
    public function viewAny(User $user): bool { return $user->can('startups.view'); }
    public function view(?User $user, StartupProject $project): bool
    {
        if ($project->status === StartupStatus::PUBLISHED) { return true; }
        return $user !== null && ($project->owner_user_id === $user->id || $user->can('startups.review') || $this->memberCan($user,$project,TeamMemberPermission::PROJECT_VIEW));
    }
    public function create(User $user): bool { return $user->can('startups.create'); }
    public function update(User $user, StartupProject $project): bool
    {
        if (! $project->status->isEditableByOwner()) { return false; }
        return ($project->owner_user_id === $user->id && $user->can('startups.update')) || $this->memberCan($user,$project,TeamMemberPermission::PROJECT_UPDATE);
    }
    public function delete(User $user, StartupProject $project): bool { return $user->can('startups.delete') && $project->owner_user_id === $user->id && $project->status->isEditableByOwner(); }
    public function submit(User $user, StartupProject $project): bool { return $user->can('startups.submit') && $project->owner_user_id === $user->id && $project->status->isEditableByOwner(); }
    public function review(User $user, StartupProject $project): bool { return $user->can('startups.review'); }
    public function publish(User $user, StartupProject $project): bool { return $user->can('startups.publish'); }
    public function manageTeam(User $user, StartupProject $project): bool { return $this->ownerWith($user,$project,'startups.team.manage') || $this->memberCan($user,$project,TeamMemberPermission::TEAM_MANAGE); }
    public function manageMetrics(User $user, StartupProject $project): bool { return $this->ownerWith($user,$project,'startups.metrics.manage') || $this->memberCan($user,$project,TeamMemberPermission::METRICS_MANAGE); }
    public function manageFinancials(User $user, StartupProject $project): bool { return $this->ownerWith($user,$project,'startups.financials.manage') || $this->memberCan($user,$project,TeamMemberPermission::FINANCIALS_MANAGE); }
    public function manageEcosystem(User $user, StartupProject $project): bool { return $this->ownerWith($user,$project,'startups.ecosystem.manage') || $this->memberCan($user,$project,TeamMemberPermission::ECOSYSTEM_MANAGE); }
    public function manageOwnership(User $user, StartupProject $project): bool { return $this->ownerWith($user,$project,'startups.ownership.manage') || $this->memberCan($user,$project,TeamMemberPermission::OWNERSHIP_MANAGE); }
    private function ownerWith(User $user, StartupProject $project, string $permission): bool { return $project->owner_user_id === $user->id && $user->can($permission); }
    private function memberCan(User $user, StartupProject $project, TeamMemberPermission $permission): bool
    {
        $member = StartupTeamMember::query()->where('startup_project_id',$project->id)->where('user_id',$user->id)->where('status',TeamMemberStatus::ACTIVE->value)->first();
        return $member?->hasPermission($permission) === true;
    }
}
