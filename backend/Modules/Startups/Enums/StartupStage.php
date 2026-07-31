<?php

declare(strict_types=1);

namespace Modules\Startups\Enums;

enum StartupStage: string
{
    case IDEA = 'idea';
    case MARKET_RESEARCH = 'market_research';
    case PROOF_OF_CONCEPT = 'proof_of_concept';
    case PROTOTYPE = 'prototype';
    case MVP = 'mvp';
    case PILOT = 'pilot';
    case BETA_USERS = 'beta_users';
    case ACTIVE_USERS = 'active_users';
    case EARLY_SALES = 'early_sales';
    case RECURRING_REVENUE = 'recurring_revenue';
    case GROWTH = 'growth';
    case EXPANSION = 'expansion';
    case ESTABLISHED = 'established';

    public function labelAr(): string
    {
        return match ($this) {
            self::IDEA => 'فكرة',
            self::MARKET_RESEARCH => 'بحث السوق',
            self::PROOF_OF_CONCEPT => 'إثبات المفهوم',
            self::PROTOTYPE => 'نموذج أولي',
            self::MVP => 'منتج أولي قابل للاستخدام (MVP)',
            self::PILOT => 'تشغيل تجريبي',
            self::BETA_USERS => 'مستخدمون تجريبيون',
            self::ACTIVE_USERS => 'مستخدمون نشطون',
            self::EARLY_SALES => 'مبيعات أولية',
            self::RECURRING_REVENUE => 'إيرادات متكررة',
            self::GROWTH => 'نمو',
            self::EXPANSION => 'توسع',
            self::ESTABLISHED => 'شركة مستقرة',
        };
    }

    public function labelEn(): string
    {
        return match ($this) {
            self::IDEA => 'Idea',
            self::MARKET_RESEARCH => 'Market research',
            self::PROOF_OF_CONCEPT => 'Proof of concept',
            self::PROTOTYPE => 'Prototype',
            self::MVP => 'Minimum viable product (MVP)',
            self::PILOT => 'Pilot',
            self::BETA_USERS => 'Beta users',
            self::ACTIVE_USERS => 'Active users',
            self::EARLY_SALES => 'Early sales',
            self::RECURRING_REVENUE => 'Recurring revenue',
            self::GROWTH => 'Growth',
            self::EXPANSION => 'Expansion',
            self::ESTABLISHED => 'Established',
        };
    }
}
