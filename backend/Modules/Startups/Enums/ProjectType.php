<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum ProjectType: string
{
    case STARTUP = 'startup';
    case SME = 'sme';
    case INVESTABLE_INITIATIVE = 'investable_initiative';
    case RESEARCH_PROJECT = 'research_project';
    case INDEPENDENT_PRODUCT = 'independent_product';
}
