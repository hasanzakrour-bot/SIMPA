<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum OperatingScope: string
{
    case LOCAL = 'local';
    case REGIONAL = 'regional';
    case GLOBAL = 'global';
}
