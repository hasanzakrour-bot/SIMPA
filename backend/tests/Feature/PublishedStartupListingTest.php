<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Startups\Models\StartupProject;
use Tests\TestCase;

final class PublishedStartupListingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_listing_returns_only_published_projects(): void
    {
        $published = StartupProject::factory()->published()->create();
        StartupProject::factory()->create();

        $this->getJson('/api/v1/projects')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $published->id);
    }
}
