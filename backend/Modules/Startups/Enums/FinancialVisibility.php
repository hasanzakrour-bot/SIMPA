<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum FinancialVisibility: string
{
    case PRIVATE = 'private';
    case APPROVED_INVESTORS = 'approved_investors';
    case PUBLIC = 'public';
}
