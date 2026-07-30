<?php

declare(strict_types=1);

namespace Modules\Verification\Enums;

enum VerificationType: string
{
    case IDENTITY = 'identity';
    case STARTUP_OWNER = 'startup_owner';
    case INVESTOR = 'investor';
    case ORGANIZATION = 'organization';
}
