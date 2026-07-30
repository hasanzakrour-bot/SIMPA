<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum StartupStage: string
{
    case IDEA = 'idea';
    case MARKET_RESEARCH = 'market_research';
    case PROOF_OF_CONCEPT = 'proof_of_concept';
    case PROTOTYPE = 'prototype';
    case MVP = 'mvp';
    case PILOT = 'pilot';
    case BETA_USERS = 'beta_users';
    case ACTIVE_USERS = 'active_users';
    case EARLY_SALES = 'early_sales';
    case RECURRING_REVENUE = 'recurring_revenue';
    case GROWTH = 'growth';
    case EXPANSION = 'expansion';
    case ESTABLISHED = 'established';
}
