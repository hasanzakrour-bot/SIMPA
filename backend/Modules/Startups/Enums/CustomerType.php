<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum CustomerType: string
{
    case B2C = 'b2c';
    case B2B = 'b2b';
    case B2G = 'b2g';
    case MIXED = 'mixed';
}
