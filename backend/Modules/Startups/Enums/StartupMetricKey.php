<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum StartupMetricKey: string
{
    case REGISTERED_USERS = 'registered_users';
    case MONTHLY_ACTIVE_USERS = 'monthly_active_users';
    case PAYING_CUSTOMERS = 'paying_customers';
    case GROWTH_RATE = 'growth_rate';
    case RETENTION_RATE = 'retention_rate';
    case CHURN_RATE = 'churn_rate';
    case DOWNLOADS_COUNT = 'downloads_count';
    case TRANSACTIONS_COUNT = 'transactions_count';
    case MONTHLY_RECURRING_REVENUE = 'mrr';
    case ANNUAL_RECURRING_REVENUE = 'arr';
    case CUSTOM = 'custom';
}
