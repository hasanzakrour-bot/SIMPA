<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Modules\Categories\Models\StartupCategory;
use Modules\InvestmentPreferences\Models\InvestorPreference;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;
use Modules\Startups\Enums\FundingRoundType;
use Modules\Startups\Enums\LegalRegistrationStatus;
use Modules\Startups\Enums\StartupStage;
use Modules\Startups\Models\StartupProject;

trait CreatesMatchingFixtures
{
    /** @return array{investor:User,owner:User,project:StartupProject,preference:InvestorPreference,category:StartupCategory} */
    private function createMatchingFixture(array $preferenceOverrides = [], array $projectOverrides = []): array
    {
        $owner = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $owner->assignRole(UserRole::STARTUP_OWNER->value);
        $investor = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $investor->assignRole(UserRole::INVESTOR->value);

        $category = StartupCategory::query()->create([
            'name_ar' => 'التكنولوجيا المالية',
            'name_en' => 'FinTech',
            'slug' => 'fintech-'.fake()->unique()->numberBetween(100, 999999),
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $country = Country::query()->create([
            'iso2' => strtoupper(fake()->unique()->lexify('??')),
            'iso3' => strtoupper(fake()->unique()->lexify('???')),
            'name_ar' => 'دولة اختبار',
            'name_en' => 'Test Country',
            'phone_code' => '+999',
            'is_active' => true,
        ]);
        $governorate = Governorate::query()->create([
            'country_id' => $country->id,
            'code' => strtoupper(fake()->unique()->lexify('???')),
            'name_ar' => 'محافظة اختبار',
            'name_en' => 'Test Region',
            'is_active' => true,
        ]);
        $city = City::query()->create([
            'country_id' => $country->id,
            'governorate_id' => $governorate->id,
            'name_ar' => 'مدينة اختبار',
            'name_en' => 'Test City',
            'is_active' => true,
        ]);

        $project = StartupProject::factory()->published()->create(array_merge([
            'owner_user_id' => $owner->id,
            'primary_category_id' => $category->id,
            'country_id' => $country->id,
            'governorate_id' => $governorate->id,
            'city_id' => $city->id,
            'stage' => StartupStage::MVP,
            'completion_percentage' => 75,
            'profile_completion_score' => 95,
            'legal_registration_status' => LegalRegistrationStatus::REGISTERED,
            'paying_customers' => 120,
            'annual_revenue' => 80000,
            'monthly_revenue' => 9000,
            'growth_rate' => 18,
            'remote_work_supported' => true,
            'impact_summary' => 'أثر اقتصادي واجتماعي قابل للقياس.',
        ], $projectOverrides));
        $project->categories()->sync([$category->id]);
        $project->fundingRequest()->create([
            'amount_requested' => 250000,
            'currency' => 'USD',
            'minimum_investment' => 50000,
            'maximum_investment' => 150000,
            'round_type' => FundingRoundType::EQUITY,
            'equity_offered_percentage' => 15,
            'equity_negotiable' => true,
            'minimum_equity_percentage' => 10,
            'maximum_equity_percentage' => 20,
            'pre_money_valuation' => 1200000,
            'post_money_valuation' => 1450000,
            'strategic_investor_required' => true,
            'accepts_multiple_investors' => true,
            'accepts_foreign_investors' => true,
        ]);

        $preference = InvestorPreference::query()->create(array_merge([
            'user_id' => $investor->id,
            'available_amount' => 500000,
            'remaining_amount' => 450000,
            'currency' => 'USD',
            'min_investment_per_project' => 25000,
            'max_investment_per_project' => 150000,
            'preferred_team_size_min' => 1,
            'preferred_team_size_max' => 10,
            'min_completion_percentage' => 50,
            'min_annual_revenue' => 20000,
            'min_customers' => 20,
            'min_growth_rate' => 5,
            'requires_mvp' => true,
            'requires_sales' => true,
            'requires_registered_company' => true,
            'target_ownership_percentage' => 15,
            'min_ownership_percentage' => 10,
            'max_ownership_percentage' => 25,
            'ownership_negotiable' => true,
            'min_valuation' => 500000,
            'max_valuation' => 3000000,
            'risk_level' => 'medium',
            'cares_about_impact' => true,
            'offers_mentorship' => true,
            'offers_network_access' => true,
            'offers_technical_support' => true,
            'exclude_without_mvp' => true,
            'exclude_without_sales' => true,
            'exclude_above_budget' => true,
            'exclude_below_ownership' => true,
            'exclude_non_negotiable' => true,
            'exclude_unregistered_company' => true,
            'completion_percentage' => 100,
        ], $preferenceOverrides));
        $preference->preferredCategories()->attach($category->id, ['priority' => 1]);
        $preference->preferredStages()->create(['stage' => StartupStage::MVP->value, 'priority' => 1]);
        $preference->preferredFundingTypes()->create(['funding_type' => 'equity', 'priority' => 1]);
        $preference->preferredLocations()->create([
            'country_id' => $country->id,
            'governorate_id' => $governorate->id,
            'city_id' => $city->id,
            'priority' => 1,
        ]);

        return compact('investor', 'owner', 'project', 'preference', 'category');
    }
}
