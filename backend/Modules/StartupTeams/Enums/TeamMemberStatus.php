<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Enums;

enum TeamMemberStatus: string
{
    case INVITED = 'invited';
    case ACTIVE = 'active';
    case DECLINED = 'declined';
    case REVOKED = 'revoked';
}
