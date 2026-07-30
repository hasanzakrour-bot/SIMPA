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

final class MatchingExclusionRulesTest extends TestCase
{
    use RefreshDatabase;
    use CreatesMatchingFixtures;

    public function test_excluded_category_makes_match_ineligible_but_keeps_explanation(): void
    {
        $this->seed([RolePermissionSeeder::class, Phase5PermissionSeeder::class]);
        Event::fake([HighMatchCalculated::class]);
        $fixture = $this->createMatchingFixture();
        $fixture['preference']->excludedCategories()->attach($fixture['category']->id);

        $match = app(MatchCalculationService::class)
            ->calculateForPair($fixture['project'], $fixture['investor']);

        $this->assertFalse($match->is_eligible);
        $this->assertTrue($match->has_exclusions);
        $this->assertSame('excluded_category', $match->exclusion_reasons[0]['code']);
        $this->assertNotEmpty($match->details);
        Event::assertNotDispatched(HighMatchCalculated::class);
    }
}
