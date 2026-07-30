<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AuthRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_startup_owner_can_register_and_receive_token(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Startup Owner',
            'email' => 'owner@simpa.test',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => UserRole::STARTUP_OWNER->value,
            'device_name' => 'phpunit',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.roles.0', UserRole::STARTUP_OWNER->value)
            ->assertJsonStructure(['data' => ['access_token', 'user' => ['id', 'email', 'roles']]]);

        $userId = $response->json('data.user.id');

        $this->assertIsInt($userId);
        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'email' => 'owner@simpa.test',
        ]);
        $this->assertDatabaseHas('user_profiles', ['user_id' => $userId]);
        $this->assertDatabaseHas('startup_owner_profiles', ['user_id' => $userId]);
    }

    public function test_public_registration_cannot_create_admin_role(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Invalid Admin',
            'email' => 'admin@simpa.test',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => UserRole::SUPER_ADMIN->value,
        ])->assertUnprocessable();
    }
}
