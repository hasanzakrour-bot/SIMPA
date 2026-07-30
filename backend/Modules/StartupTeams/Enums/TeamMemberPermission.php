<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Enums;

enum TeamMemberPermission: string
{
    case PROJECT_VIEW = 'project.view';
    case PROJECT_UPDATE = 'project.update';
    case TEAM_MANAGE = 'team.manage';
    case METRICS_MANAGE = 'metrics.manage';
    case FINANCIALS_MANAGE = 'financials.manage';
    case ECOSYSTEM_MANAGE = 'ecosystem.manage';
    case OWNERSHIP_MANAGE = 'ownership.manage';
}
