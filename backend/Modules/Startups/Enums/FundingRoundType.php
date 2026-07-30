<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum FundingRoundType: string
{
    case PRE_SEED = 'pre_seed';
    case SEED = 'seed';
    case SERIES_A = 'series_a';
    case SERIES_B = 'series_b';
    case BRIDGE = 'bridge';
    case PROJECT_FINANCE = 'project_finance';
    case EQUITY = 'equity';
    case CONVERTIBLE_NOTE = 'convertible_note';
    case DEBT = 'debt';
    case STRATEGIC_PARTNERSHIP = 'strategic_partnership';
}
