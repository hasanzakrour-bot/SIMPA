<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Modules\Startups\Models\StartupProject;
use Tests\TestCase;

final class FundingAllocationValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_funding_allocations_must_equal_one_hundred_percent(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $owner = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $owner->assignRole(UserRole::STARTUP_OWNER->value);
        Sanctum::actingAs($owner);

        $project = StartupProject::factory()->create(['owner_user_id' => $owner->id]);
        $project->fundingRequest()->create([
            'amount_requested' => 100000,
            'currency' => 'USD',
            'round_type' => 'seed',
            'equity_negotiable' => true,
        ]);

        $this->putJson("/api/v1/startups/{$project->id}/funding/allocations", [
            'allocations' => [
                ['category' => 'product_development', 'percentage' => 50],
                ['category' => 'marketing', 'percentage' => 40],
            ],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('allocations');
    }
}
