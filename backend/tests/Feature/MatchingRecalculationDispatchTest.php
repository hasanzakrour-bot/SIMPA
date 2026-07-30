<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\Phase5PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Modules\Matching\Jobs\CalculateInvestorMatchesJob;
use Tests\Support\CreatesMatchingFixtures;
use Tests\TestCase;

final class MatchingRecalculationDispatchTest extends TestCase
{
    use RefreshDatabase;
    use CreatesMatchingFixtures;

    public function test_investor_recalculation_is_queued(): void
    {
        $this->seed([RolePermissionSeeder::class, Phase5PermissionSeeder::class]);
        $fixture = $this->createMatchingFixture();
        Queue::fake();
        Sanctum::actingAs($fixture['investor']);

        $this->postJson('/api/v1/investor/matches/recalculate')
            ->assertStatus(202)
            ->assertJsonPath('data.queued', true);

        Queue::assertPushed(
            CalculateInvestorMatchesJob::class,
            fn (CalculateInvestorMatchesJob $job): bool => $job->investorUserId === $fixture['investor']->id
        );
    }
}
