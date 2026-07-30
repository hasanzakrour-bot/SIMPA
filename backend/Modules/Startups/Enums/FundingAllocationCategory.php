<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum FundingAllocationCategory: string
{
    case PRODUCT_DEVELOPMENT = 'product_development';
    case SALARIES = 'salaries';
    case MARKETING = 'marketing';
    case SALES = 'sales';
    case INFRASTRUCTURE = 'infrastructure';
    case EQUIPMENT = 'equipment';
    case RESEARCH_AND_DEVELOPMENT = 'research_and_development';
    case LICENSES = 'licenses';
    case GEOGRAPHIC_EXPANSION = 'geographic_expansion';
    case INVENTORY = 'inventory';
    case CONSULTING = 'consulting';
    case LEGAL_EXPENSES = 'legal_expenses';
    case RESERVE = 'reserve';
    case OTHER = 'other';
}
