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

    public function labelAr(): string
    {
        return match ($this) {
            self::PRE_SEED => 'ما قبل التأسيس',
            self::SEED => 'التمويل التأسيسي',
            self::SERIES_A => 'الجولة A',
            self::SERIES_B => 'الجولة B',
            self::BRIDGE => 'جولة جسرية',
            self::PROJECT_FINANCE => 'تمويل مشروع',
            self::EQUITY => 'تمويل مقابل حصة',
            self::CONVERTIBLE_NOTE => 'قرض قابل للتحويل',
            self::DEBT => 'تمويل بالدين',
            self::STRATEGIC_PARTNERSHIP => 'شراكة استراتيجية',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::PRE_SEED => 'Pre-seed',
            self::SEED => 'Seed',
            self::SERIES_A => 'Series A',
            self::SERIES_B => 'Series B',
            self::BRIDGE => 'Bridge round',
            self::PROJECT_FINANCE => 'Project finance',
            self::EQUITY => 'Equity',
            self::CONVERTIBLE_NOTE => 'Convertible note',
            self::DEBT => 'Debt',
            self::STRATEGIC_PARTNERSHIP => 'Strategic partnership',
        };
    }
}
