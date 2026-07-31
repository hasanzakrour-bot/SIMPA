<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class AdminTeamManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_and_suspend_support_staff(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('super_admin');
        Sanctum::actingAs($admin);

        $memberId = $this->postJson('/api/v1/admin/team', [
            'name' => 'Support Member', 'email' => 'support.member@simpa.test', 'role' => 'support_agent', 'password' => 'Password123!',
        ])->assertCreated()->assertJsonPath('data.member.roles.0', 'support_agent')->json('data.member.id');

        $this->patchJson("/api/v1/admin/team/{$memberId}", ['status' => 'suspended'])
            ->assertOk()->assertJsonPath('data.status', 'suspended');
    }
}
