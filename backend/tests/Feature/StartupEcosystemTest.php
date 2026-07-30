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

final class StartupEcosystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_manages_competitors_markets_and_partnerships(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $owner=User::factory()->create(['status'=>AccountStatus::ACTIVE]);
        $owner->assignRole(UserRole::STARTUP_OWNER->value);
        $project=StartupProject::factory()->create(['owner_user_id'=>$owner->id]);
        Sanctum::actingAs($owner);
        $this->putJson("/api/v1/startups/{$project->id}/competitors", ['competitors'=>[
            ['name'=>'Competitor One','competitor_type'=>'direct','differentiation'=>'Better workflow','is_public'=>true],
        ]])->assertOk()->assertJsonCount(1,'data.competitors');
        $this->putJson("/api/v1/startups/{$project->id}/markets", ['markets'=>[
            ['market_name'=>'MENA HealthTech','entry_type'=>'target','priority'=>1,'estimated_size'=>10000000,'currency'=>'USD','is_public'=>true],
        ]])->assertOk()->assertJsonCount(1,'data.structured_markets');
        $this->putJson("/api/v1/startups/{$project->id}/partnerships", ['partnerships'=>[
            ['partner_name'=>'Regional Accelerator','status'=>'active','summary'=>'Acceleration partnership','is_public'=>true],
        ]])->assertOk()->assertJsonCount(1,'data.partnerships');
    }
}
