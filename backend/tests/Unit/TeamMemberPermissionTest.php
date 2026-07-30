<?php

declare(strict_types=1);

namespace Tests\Unit;

use Modules\StartupTeams\Enums\TeamMemberPermission;
use Modules\StartupTeams\Models\StartupTeamMember;
use PHPUnit\Framework\TestCase;

final class TeamMemberPermissionTest extends TestCase
{
    public function test_member_permission_is_checked_strictly(): void
    {
        $member = new StartupTeamMember(['permissions'=>['project.view','metrics.manage']]);
        self::assertTrue($member->hasPermission(TeamMemberPermission::PROJECT_VIEW));
        self::assertTrue($member->hasPermission('metrics.manage'));
        self::assertFalse($member->hasPermission(TeamMemberPermission::TEAM_MANAGE));
    }
}
