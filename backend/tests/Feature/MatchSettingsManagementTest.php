<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\Phase5PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class MatchSettingsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_updates_weights_and_total_must_equal_one_hundred(): void
    {
        $this->seed([RolePermissionSeeder::class, Phase5PermissionSeeder::class]);
        $admin = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $admin->assignRole(UserRole::SUPER_ADMIN->value);
        Sanctum::actingAs($admin);

        $settings = [
            ['key' => 'category', 'weight' => 18, 'is_enabled' => true],
            ['key' => 'stage', 'weight' => 12, 'is_enabled' => true],
            ['key' => 'amount', 'weight' => 15, 'is_enabled' => true],
            ['key' => 'deal_terms', 'weight' => 15, 'is_enabled' => true],
            ['key' => 'location', 'weight' => 10, 'is_enabled' => true],
            ['key' => 'traction', 'weight' => 10, 'is_enabled' => true],
            ['key' => 'team', 'weight' => 10, 'is_enabled' => true],
            ['key' => 'risk_conditions', 'weight' => 5, 'is_enabled' => true],
            ['key' => 'strategic_value', 'weight' => 5, 'is_enabled' => true],
        ];

        $this->putJson('/api/v1/admin/matching/settings', ['settings' => $settings])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.key', 'category');

        $settings[0]['weight'] = 17;
        $this->putJson('/api/v1/admin/matching/settings', ['settings' => $settings])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('settings');

        $this->assertDatabaseHas('audit_logs', [
            'actor_user_id' => $admin->id,
            'action' => 'matching.settings.updated',
        ]);
    }
}
