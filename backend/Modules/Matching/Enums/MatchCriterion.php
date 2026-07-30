<?php

declare(strict_types=1);

namespace Modules\Matching\Enums;

enum MatchCriterion: string
{
    case CATEGORY = 'category';
    case STAGE = 'stage';
    case AMOUNT = 'amount';
    case DEAL_TERMS = 'deal_terms';
    case LOCATION = 'location';
    case TRACTION = 'traction';
    case TEAM = 'team';
    case RISK_CONDITIONS = 'risk_conditions';
    case STRATEGIC_VALUE = 'strategic_value';
}
