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
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;
use Tests\TestCase;

final class InvestorPreferenceValidationTest extends TestCase
{
    use RefreshDatabase;

    private User $investor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RolePermissionSeeder::class, Phase4PermissionSeeder::class]);
        $this->investor = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $this->investor->assignRole(UserRole::INVESTOR->value);
        Sanctum::actingAs($this->investor);
    }

    public function test_invalid_ranges_and_category_overlap_are_rejected(): void
    {
        $category = StartupCategory::query()->create([
            'name_ar' => 'تقنية','name_en' => 'Tech','slug' => 'tech','sort_order' => 1,'is_active' => true,
        ]);

        $this->putJson('/api/v1/investor/preferences', [
            'currency' => 'USD',
            'available_amount' => 100000,
            'remaining_amount' => 120000,
            'min_investment_per_project' => 90000,
            'max_investment_per_project' => 10000,
            'min_ownership_percentage' => 30,
            'max_ownership_percentage' => 10,
            'preferred_category_ids' => [$category->id],
            'excluded_category_ids' => [$category->id],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors([
                'remaining_amount','max_investment_per_project','max_ownership_percentage','excluded_category_ids',
            ]);
    }

    public function test_location_hierarchy_must_be_consistent(): void
    {
        $first = Country::query()->create([
            'iso2' => 'SY','iso3' => 'SYR','name_ar' => 'سوريا','name_en' => 'Syria','phone_code' => '+963','is_active' => true,
        ]);
        $second = Country::query()->create([
            'iso2' => 'NL','iso3' => 'NLD','name_ar' => 'هولندا','name_en' => 'Netherlands','phone_code' => '+31','is_active' => true,
        ]);
        $governorate = Governorate::query()->create([
            'country_id' => $first->id,'code' => 'DAM','name_ar' => 'دمشق','name_en' => 'Damascus','is_active' => true,
        ]);

        $this->putJson('/api/v1/investor/preferences', [
            'currency' => 'USD',
            'preferred_locations' => [[
                'country_id' => $second->id,
                'governorate_id' => $governorate->id,
            ]],
        ])->assertUnprocessable()->assertJsonValidationErrors(['preferred_locations.0.governorate_id']);
    }
}
