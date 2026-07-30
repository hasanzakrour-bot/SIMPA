<?php

declare(strict_types=1);

namespace Modules\Profiles\Enums;

enum InvestorType: string
{
    case ANGEL = 'angel_investor';
    case VENTURE_CAPITAL = 'venture_capital';
    case INVESTMENT_COMPANY = 'investment_company';
    case INCUBATOR = 'incubator';
    case ACCELERATOR = 'accelerator';
    case STRATEGIC_CORPORATE = 'strategic_corporate';
    case FAMILY_OFFICE = 'family_office';
    case INSTITUTIONAL = 'institutional_investor';
    case GOVERNMENT = 'government_investor';
    case INVESTOR_NETWORK = 'investor_network';
}
