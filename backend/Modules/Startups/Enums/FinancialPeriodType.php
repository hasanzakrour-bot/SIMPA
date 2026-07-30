<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum FinancialPeriodType: string
{
    case MONTHLY = 'monthly';
    case QUARTERLY = 'quarterly';
    case ANNUAL = 'annual';
    case CUSTOM = 'custom';
}
