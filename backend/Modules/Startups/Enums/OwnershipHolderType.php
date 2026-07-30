<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum OwnershipHolderType: string
{
    case FOUNDER = 'founder';
    case TEAM_MEMBER = 'team_member';
    case INVESTOR = 'investor';
    case COMPANY = 'company';
    case OPTION_POOL = 'option_pool';
    case OTHER = 'other';
}
