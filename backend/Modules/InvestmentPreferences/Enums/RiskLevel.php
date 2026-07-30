<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Enums;

enum RiskLevel: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';

    public function labelAr(): string
    {
        return match ($this) {
            self::LOW => 'منخفض',
            self::MEDIUM => 'متوسط',
            self::HIGH => 'مرتفع',
        };
    }

    public function labelEn(): string
    {
        return ucfirst($this->value);
    }
}
