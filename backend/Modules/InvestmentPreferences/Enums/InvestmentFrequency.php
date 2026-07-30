<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Enums;

enum InvestmentFrequency: string
{
    case ONCE = 'once';
    case MONTHLY = 'monthly';
    case QUARTERLY = 'quarterly';
    case ANNUALLY = 'annually';

    public function labelAr(): string
    {
        return match ($this) {
            self::ONCE => 'مرة واحدة',
            self::MONTHLY => 'شهريًا',
            self::QUARTERLY => 'ربع سنوي',
            self::ANNUALLY => 'سنويًا',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::ONCE => 'Once',
            self::MONTHLY => 'Monthly',
            self::QUARTERLY => 'Quarterly',
            self::ANNUALLY => 'Annually',
        };
    }
}
