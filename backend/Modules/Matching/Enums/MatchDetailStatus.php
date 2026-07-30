<?php

declare(strict_types=1);

namespace Modules\Matching\Enums;

enum MatchDetailStatus: string
{
    case MATCHED = 'matched';
    case PARTIAL = 'partial';
    case UNMATCHED = 'unmatched';
    case EXCLUDED = 'excluded';
    case NOT_APPLICABLE = 'not_applicable';
}
