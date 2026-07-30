<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum LegalRegistrationStatus: string
{
    case NOT_REGISTERED = 'not_registered';
    case IN_PROGRESS = 'in_progress';
    case REGISTERED = 'registered';
}
