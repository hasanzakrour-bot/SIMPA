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

final class StartupOwnershipValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cap_table_must_equal_one_hundred_percent(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $owner=User::factory()->create(['status'=>AccountStatus::ACTIVE]);
        $owner->assignRole(UserRole::STARTUP_OWNER->value);
        $project=StartupProject::factory()->create(['owner_user_id'=>$owner->id]);
        Sanctum::actingAs($owner);
        $base=['has_voting_rights'=>true,'has_board_seat'=>false];
        $this->putJson("/api/v1/startups/{$project->id}/ownerships", ['ownerships'=>[
            array_merge($base,['holder_name'=>'Founder','holder_type'=>'founder','ownership_percentage'=>70]),
            array_merge($base,['holder_name'=>'Option Pool','holder_type'=>'option_pool','ownership_percentage'=>20]),
        ]])->assertUnprocessable();
        $this->putJson("/api/v1/startups/{$project->id}/ownerships", ['ownerships'=>[
            array_merge($base,['holder_name'=>'Founder','holder_type'=>'founder','ownership_percentage'=>70]),
            array_merge($base,['holder_name'=>'Option Pool','holder_type'=>'option_pool','ownership_percentage'=>20]),
            array_merge($base,['holder_name'=>'Angel','holder_type'=>'investor','ownership_percentage'=>10]),
        ]])->assertOk()->assertJsonCount(3,'data.ownerships');
    }
}
