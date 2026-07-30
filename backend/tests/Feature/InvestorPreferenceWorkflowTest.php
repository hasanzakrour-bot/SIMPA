<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\Phase4PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Modules\Categories\Models\StartupCategory;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;
use Tests\TestCase;

final class InvestorPreferenceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_investor_can_save_complete_preferences_with_relations(): void
    {
        $this->seed([RolePermissionSeeder::class, Phase4PermissionSeeder::class]);
        $investor = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $investor->assignRole(UserRole::INVESTOR->value);
        Sanctum::actingAs($investor);

        $technology = StartupCategory::query()->create([
            'name_ar' => 'التكنولوجيا','name_en' => 'Technology','slug' => 'technology','sort_order' => 1,'is_active' => true,
        ]);
        $health = StartupCategory::query()->create([
            'name_ar' => 'الصحة','name_en' => 'Health','slug' => 'health','sort_order' => 2,'is_active' => true,
        ]);
        $country = Country::query()->create([
            'iso2' => 'SY','iso3' => 'SYR','name_ar' => 'سوريا','name_en' => 'Syria','phone_code' => '+963','is_active' => true,
        ]);
        $governorate = Governorate::query()->create([
            'country_id' => $country->id,'code' => 'DAM','name_ar' => 'دمشق','name_en' => 'Damascus','is_active' => true,
        ]);
        $city = City::query()->create([
            'country_id' => $country->id,'governorate_id' => $governorate->id,'name_ar' => 'دمشق','name_en' => 'Damascus','is_active' => true,
        ]);

        $response = $this->putJson('/api/v1/investor/preferences', [
            'available_amount' => 500000,
            'currency' => 'usd',
            'min_investment_per_project' => 25000,
            'max_investment_per_project' => 150000,
            'target_projects_count' => 6,
            'remaining_amount' => 450000,
            'investment_frequency' => 'quarterly',
            'can_co_invest' => true,
            'can_lead_round' => true,
            'accepts_remote_projects' => true,
            'accepts_international_projects' => false,
            'preferred_team_size_min' => 2,
            'preferred_team_size_max' => 20,
            'min_completion_percentage' => 45,
            'min_annual_revenue' => 10000,
            'min_customers' => 50,
            'min_growth_rate' => 8,
            'requires_mvp' => true,
            'requires_sales' => false,
            'requires_registered_company' => false,
            'target_ownership_percentage' => 15,
            'min_ownership_percentage' => 10,
            'max_ownership_percentage' => 25,
            'ownership_negotiable' => true,
            'min_valuation' => 100000,
            'max_valuation' => 3000000,
            'risk_level' => 'medium',
            'expected_holding_years' => 5,
            'expected_return_percentage' => 30,
            'exit_strategy' => 'acquisition',
            'offers_mentorship' => true,
            'offers_network_access' => true,
            'preferred_category_ids' => [$technology->id],
            'excluded_category_ids' => [$health->id],
            'preferred_stages' => ['mvp','early_sales','growth'],
            'preferred_funding_types' => ['equity','convertible_note'],
            'preferred_locations' => [[
                'country_id' => $country->id,
                'governorate_id' => $governorate->id,
                'city_id' => $city->id,
            ]],
            'excluded_locations' => [],
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.capacity.currency', 'USD')
            ->assertJsonPath('data.preferred_categories.0.id', $technology->id)
            ->assertJsonPath('data.preferred_stages.0.value', 'mvp');

        $this->assertDatabaseHas('investor_preferences', [
            'user_id' => $investor->id,
            'currency' => 'USD',
            'risk_level' => 'medium',
        ]);
        $this->assertDatabaseHas('investor_preferred_categories', ['startup_category_id' => $technology->id]);
        $this->assertDatabaseHas('investor_excluded_categories', ['startup_category_id' => $health->id]);
        $this->assertDatabaseHas('audit_logs', ['actor_user_id' => $investor->id, 'action' => 'investor.preferences.updated']);

        $this->getJson('/api/v1/investor/preferences')
            ->assertOk()
            ->assertJsonPath('data.project_requirements.requires_mvp', true);
    }
}
