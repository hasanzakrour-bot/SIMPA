<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Enums;

enum ExitStrategy: string
{
    case ACQUISITION = 'acquisition';
    case IPO = 'ipo';
    case SECONDARY_SALE = 'secondary_sale';
    case FOUNDER_BUYBACK = 'founder_buyback';
    case DIVIDENDS = 'dividends';
    case STRATEGIC_MERGER = 'strategic_merger';
    case FLEXIBLE = 'flexible';

    public function labelAr(): string
    {
        return match ($this) {
            self::ACQUISITION => 'استحواذ',
            self::IPO => 'طرح عام أولي',
            self::SECONDARY_SALE => 'بيع ثانوي',
            self::FOUNDER_BUYBACK => 'إعادة شراء المؤسسين',
            self::DIVIDENDS => 'توزيعات أرباح',
            self::STRATEGIC_MERGER => 'اندماج استراتيجي',
            self::FLEXIBLE => 'مرنة',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::ACQUISITION => 'Acquisition',
            self::IPO => 'IPO',
            self::SECONDARY_SALE => 'Secondary sale',
            self::FOUNDER_BUYBACK => 'Founder buyback',
            self::DIVIDENDS => 'Dividends',
            self::STRATEGIC_MERGER => 'Strategic merger',
            self::FLEXIBLE => 'Flexible',
        };
    }
}
