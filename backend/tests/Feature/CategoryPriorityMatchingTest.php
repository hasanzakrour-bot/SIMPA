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

final class CategoryPriorityMatchingTest extends TestCase
{
    use RefreshDatabase;
    use CreatesMatchingFixtures;

    public function test_primary_sector_match_uses_investor_priority_and_is_explainable(): void
    {
        $this->seed([RolePermissionSeeder::class, Phase5PermissionSeeder::class]);
        Event::fake([HighMatchCalculated::class]);
        $fixture = $this->createMatchingFixture();
        $fixture['preference']->preferredCategories()->updateExistingPivot($fixture['category']->id, ['priority' => 3]);

        $match = app(MatchCalculationService::class)
            ->calculateForPair($fixture['project'], $fixture['investor']);

        $categoryDetail = $match->details->first(
            fn ($detail): bool => $detail->criterion_key->value === 'category'
        );

        $this->assertNotNull($categoryDetail);
        $this->assertSame(90.0, (float) $categoryDetail->raw_score);
        $this->assertSame(3, (int) $categoryDetail->evidence['investor_priority']);
        $this->assertStringContainsString('الأولوية', $categoryDetail->explanation_ar);
    }
}
