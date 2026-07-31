<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Modules\Startups\Models\StartupProject;
use Tests\TestCase;

final class StartupProjectLinkWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_replaces_project_links(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $owner = User::factory()->create(['status' => 'active']);
        $owner->assignRole('startup_owner');
        $project = StartupProject::factory()->create(['owner_user_id' => $owner->id, 'status' => 'draft']);
        Sanctum::actingAs($owner);

        $this->putJson("/api/v1/startups/{$project->id}/links", ['links' => [
            ['type' => 'demo', 'title' => 'Product demo', 'url' => 'https://example.com/demo', 'is_public' => true],
            ['type' => 'repository', 'title' => 'Repository', 'url' => 'https://example.com/repository', 'is_public' => false],
        ]])->assertOk()->assertJsonCount(2, 'data');
    }
}
