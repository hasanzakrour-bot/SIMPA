<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\LocationSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Country;
use Tests\TestCase;

final class ProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_startup_owner_can_update_common_and_role_profile(): void
    {
        $this->seed([RolePermissionSeeder::class, LocationSeeder::class]);

        $user = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $user->assignRole(UserRole::STARTUP_OWNER->value);
        Sanctum::actingAs($user);

        $country = Country::query()->where('iso2', 'SY')->firstOrFail();
        $city = City::query()->where('name_en', 'Damascus')->firstOrFail();

        $this->patchJson('/api/v1/profile', [
            'phone_country_code' => '+963',
            'phone_number' => '944123456',
            'nationality_country_id' => $country->id,
            'residence_country_id' => $country->id,
            'governorate_id' => $city->governorate_id,
            'city_id' => $city->id,
            'job_title' => 'Founder',
            'bio' => 'Founder building a technology startup.',
            'years_experience' => 4,
            'preferred_language' => 'ar',
        ])->assertOk()->assertJsonPath('success', true);

        $this->patchJson('/api/v1/profile/startup-owner', [
            'working_commitment' => 'full_time',
            'commitment_percentage' => 100,
            'can_relocate' => true,
            'skills' => ['Product', 'Laravel'],
        ])->assertOk()->assertJsonPath('data.commitment_percentage', 100);

        $this->assertDatabaseHas('user_profiles', ['user_id' => $user->id, 'city_id' => $city->id]);
        $this->assertDatabaseHas('startup_owner_profiles', ['user_id' => $user->id, 'commitment_percentage' => 100]);
        $this->assertDatabaseHas('audit_logs', ['actor_user_id' => $user->id, 'action' => 'profile.common.updated']);
    }

    public function test_startup_owner_cannot_update_investor_profile(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $user->assignRole(UserRole::STARTUP_OWNER->value);
        Sanctum::actingAs($user);

        $this->patchJson('/api/v1/profile/investor', [
            'investor_type' => 'angel_investor',
        ])->assertForbidden();
    }
}
