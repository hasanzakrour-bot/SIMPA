<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Enums;

enum FundingInstrument: string
{
    case EQUITY = 'equity';
    case CONVERTIBLE_NOTE = 'convertible_note';
    case DEBT = 'debt';
    case PROJECT_FINANCE = 'project_finance';
    case STRATEGIC_PARTNERSHIP = 'strategic_partnership';

    public function labelAr(): string
    {
        return match ($this) {
            self::EQUITY => 'تمويل مقابل حصة',
            self::CONVERTIBLE_NOTE => 'قرض قابل للتحويل',
            self::DEBT => 'تمويل بالدين',
            self::PROJECT_FINANCE => 'تمويل مشروع',
            self::STRATEGIC_PARTNERSHIP => 'شراكة استراتيجية',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::EQUITY => 'Equity',
            self::CONVERTIBLE_NOTE => 'Convertible note',
            self::DEBT => 'Debt',
            self::PROJECT_FINANCE => 'Project finance',
            self::STRATEGIC_PARTNERSHIP => 'Strategic partnership',
        };
    }
}
