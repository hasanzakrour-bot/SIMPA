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
use Tests\TestCase;

final class InvestorPreferenceAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_startup_owner_cannot_access_investor_preferences(): void
    {
        $this->seed([RolePermissionSeeder::class, Phase4PermissionSeeder::class]);
        $owner = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $owner->assignRole(UserRole::STARTUP_OWNER->value);
        Sanctum::actingAs($owner);

        $this->getJson('/api/v1/investor/preferences')->assertForbidden();
        $this->putJson('/api/v1/investor/preferences', ['currency' => 'USD'])->assertForbidden();
    }

    public function test_guest_cannot_access_investor_preferences(): void
    {
        $this->getJson('/api/v1/investor/preferences')->assertUnauthorized();
    }
}
