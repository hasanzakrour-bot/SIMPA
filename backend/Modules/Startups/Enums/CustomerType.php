<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum CustomerType: string
{
    case B2C = 'b2c';
    case B2B = 'b2b';
    case B2G = 'b2g';
    case MIXED = 'mixed';

    public function labelAr(): string
    {
        return match ($this) {
            self::B2C => 'شركات إلى أفراد (B2C)',
            self::B2B => 'شركات إلى شركات (B2B)',
            self::B2G => 'شركات إلى جهات حكومية (B2G)',
            self::MIXED => 'نموذج مختلط',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::B2C => 'Business to consumer (B2C)',
            self::B2B => 'Business to business (B2B)',
            self::B2G => 'Business to government (B2G)',
            self::MIXED => 'Mixed model',
        };
    }
}
