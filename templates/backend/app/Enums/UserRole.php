<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case REVIEWER = 'reviewer';
    case STARTUP_OWNER = 'startup_owner';
    case INVESTOR = 'investor';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'مدير النظام',
            self::REVIEWER => 'مدقق',
            self::STARTUP_OWNER => 'صاحب مشروع',
            self::INVESTOR => 'مستثمر',
        };
    }
}
