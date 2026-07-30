<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum PartnershipStatus: string
{
    case PROSPECTIVE = 'prospective';
    case NEGOTIATING = 'negotiating';
    case ACTIVE = 'active';
    case COMPLETED = 'completed';
    case TERMINATED = 'terminated';
}
