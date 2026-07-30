<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Modules\Categories\Models\StartupCategory;

final class StartupCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['التكنولوجيا', 'Technology'],
            ['الذكاء الاصطناعي', 'Artificial Intelligence'],
            ['البرمجيات كخدمة', 'Software as a Service'],
            ['التجارة الإلكترونية', 'E-Commerce'],
            ['التكنولوجيا المالية', 'FinTech'],
            ['التكنولوجيا الصحية', 'HealthTech'],
            ['التكنولوجيا التعليمية', 'EdTech'],
            ['التكنولوجيا الزراعية', 'AgriTech'],
            ['الصناعة', 'Industry'],
            ['الطاقة', 'Energy'],
            ['الطاقة المتجددة', 'Renewable Energy'],
            ['العقارات والتقنية', 'PropTech'],
            ['النقل والخدمات اللوجستية', 'Transportation and Logistics'],
            ['السياحة', 'Tourism'],
            ['الأغذية والمشروبات', 'Food and Beverage'],
            ['الأمن السيبراني', 'Cybersecurity'],
            ['الروبوتات', 'Robotics'],
            ['إنترنت الأشياء', 'Internet of Things'],
            ['الألعاب الإلكترونية', 'Gaming'],
            ['الإعلام والمحتوى', 'Media and Content'],
            ['الخدمات الحكومية الرقمية', 'GovTech'],
            ['البيئة والاستدامة', 'Environment and Sustainability'],
            ['التكنولوجيا الحيوية', 'Biotechnology'],
            ['الأجهزة الطبية', 'Medical Devices'],
            ['الخدمات المهنية', 'Professional Services'],
            ['المشاريع الاجتماعية', 'Social Impact'],
            ['أخرى', 'Other'],
        ];

        foreach ($categories as $index => [$nameAr, $nameEn]) {
            StartupCategory::withTrashed()->updateOrCreate(
                ['slug' => Str::slug($nameEn)],
                [
                    'name_ar' => $nameAr,
                    'name_en' => $nameEn,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                    'deleted_at' => null,
                ]
            );
        }
    }
}
