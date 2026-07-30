<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\Phase5PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Laravel\Sanctum\Sanctum;
use Modules\Matching\Events\HighMatchCalculated;
use Modules\Matching\Services\MatchCalculationService;
use Tests\Support\CreatesMatchingFixtures;
use Tests\TestCase;

final class MatchPrivacyApiTest extends TestCase
{
    use RefreshDatabase;
    use CreatesMatchingFixtures;

    public function test_owner_sees_anonymous_investor_and_investor_sees_own_identity(): void
    {
        $this->seed([RolePermissionSeeder::class, Phase5PermissionSeeder::class]);
        Event::fake([HighMatchCalculated::class]);
        $fixture = $this->createMatchingFixture();
        app(MatchCalculationService::class)->calculateForPair($fixture['project'], $fixture['investor']);

        Sanctum::actingAs($fixture['owner']);
        $this->getJson('/api/v1/startups/'.$fixture['project']->id.'/matches')
            ->assertOk()
            ->assertJsonPath('data.0.investor.identity_hidden', true)
            ->assertJsonPath('data.0.investor.name', null)
            ->assertJsonMissing(['email' => $fixture['investor']->email]);

        Sanctum::actingAs($fixture['investor']);
        $this->getJson('/api/v1/investor/matches')
            ->assertOk()
            ->assertJsonPath('data.0.investor.identity_hidden', false)
            ->assertJsonPath('data.0.investor.email', $fixture['investor']->email);
    }
}
