<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\Phase5PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Modules\Matching\Events\HighMatchCalculated;
use Modules\Matching\Services\MatchCalculationService;
use Tests\Support\CreatesMatchingFixtures;
use Tests\TestCase;

final class MatchingEngineScoringTest extends TestCase
{
    use RefreshDatabase;
    use CreatesMatchingFixtures;

    public function test_weighted_engine_creates_explainable_high_match(): void
    {
        $this->seed([RolePermissionSeeder::class, Phase5PermissionSeeder::class]);
        Event::fake([HighMatchCalculated::class]);
        $fixture = $this->createMatchingFixture();

        $match = app(MatchCalculationService::class)
            ->calculateForPair($fixture['project'], $fixture['investor']);

        $this->assertTrue($match->is_eligible);
        $this->assertGreaterThanOrEqual(80, (float) $match->score);
        $this->assertCount(9, $match->details);
        $this->assertDatabaseHas('project_matches', [
            'startup_project_id' => $fixture['project']->id,
            'investor_user_id' => $fixture['investor']->id,
            'is_eligible' => true,
            'algorithm_version' => 'weighted-v1',
        ]);
        $this->assertDatabaseHas('match_score_details', [
            'project_match_id' => $match->id,
            'criterion_key' => 'category',
        ]);
        Event::assertDispatched(HighMatchCalculated::class);
    }
}
