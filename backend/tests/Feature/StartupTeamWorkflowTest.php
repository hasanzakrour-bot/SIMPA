<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Modules\StartupTeams\Notifications\StartupTeamInvitationNotification;
use Modules\Startups\Models\StartupProject;
use Tests\TestCase;

final class StartupTeamWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_invites_member_and_member_accepts_with_project_permission(): void
    {
        Notification::fake();
        $this->seed(RolePermissionSeeder::class);
        $owner = User::factory()->create(['status'=>AccountStatus::ACTIVE]);
        $owner->assignRole(UserRole::STARTUP_OWNER->value);
        $project = StartupProject::factory()->create(['owner_user_id'=>$owner->id]);
        Sanctum::actingAs($owner);

        $this->postJson("/api/v1/startups/{$project->id}/team", [
            'full_name'=>'Team Member','email'=>'member@simpa.test','job_title'=>'CTO','project_role'=>'Technical Lead',
            'is_full_time'=>true,'skills'=>['Laravel','React'],'ownership_percentage'=>10,
            'permissions'=>['project.view','project.update','metrics.manage'],
        ])->assertCreated()->assertJsonPath('data.status','invited');

        $token = null;
        Notification::assertSentOnDemand(StartupTeamInvitationNotification::class, function ($notification) use (&$token): bool {
            $token = $notification->token;
            return strlen($token) === 64;
        });
        $memberUser = User::factory()->create(['email'=>'member@simpa.test','status'=>AccountStatus::ACTIVE]);
        Sanctum::actingAs($memberUser);
        $this->postJson("/api/v1/team-invitations/{$token}/accept")
            ->assertOk()->assertJsonPath('data.status','active');
        $this->patchJson("/api/v1/startups/{$project->id}/basic", ['tagline'=>'Updated by team member'])
            ->assertOk()->assertJsonPath('data.basic.tagline','Updated by team member');
        $this->assertDatabaseHas('startup_team_members',['startup_project_id'=>$project->id,'user_id'=>$memberUser->id,'status'=>'active']);
    }
}
