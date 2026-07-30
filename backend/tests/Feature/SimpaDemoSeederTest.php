<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\SimpaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class SimpaDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_is_idempotent_and_demo_accounts_can_login(): void
    {
        $this->seed(SimpaDemoSeeder::class);
        $this->seed(SimpaDemoSeeder::class);

        $this->assertDatabaseCount('users', 4);
        $this->assertDatabaseHas('startup_projects', ['slug' => 'simpa-demo-fintech', 'status' => 'published']);
        $this->assertDatabaseHas('startup_projects', ['slug' => 'simpa-demo-healthtech', 'status' => 'published']);
        $this->assertDatabaseHas('startup_projects', ['slug' => 'simpa-demo-agritech-draft', 'status' => 'draft']);
        $this->assertDatabaseHas('project_matches', ['score' => 92.50, 'is_eligible' => true]);
        $this->assertDatabaseHas('deals', ['status' => 'due_diligence', 'currency' => 'USD']);
        $this->assertDatabaseHas('conversations', ['status' => 'active']);

        foreach (['admin@simpa.test', 'reviewer@simpa.test', 'owner@simpa.test', 'investor@simpa.test'] as $email) {
            $this->postJson('/api/v1/auth/login', [
                'email' => $email,
                'password' => 'Password123!',
                'device_name' => 'release-test',
            ])->assertOk()->assertJsonPath('success', true);
        }
    }
}
