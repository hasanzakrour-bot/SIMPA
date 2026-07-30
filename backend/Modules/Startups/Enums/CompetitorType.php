<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum CompetitorType: string
{
    case DIRECT = 'direct';
    case INDIRECT = 'indirect';
    case SUBSTITUTE = 'substitute';
}
