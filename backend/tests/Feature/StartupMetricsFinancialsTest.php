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

final class StartupMetricsFinancialsTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_replaces_metrics_and_financial_periods_and_summary_is_synced(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $owner=User::factory()->create(['status'=>AccountStatus::ACTIVE]);
        $owner->assignRole(UserRole::STARTUP_OWNER->value);
        $project=StartupProject::factory()->create(['owner_user_id'=>$owner->id]);
        Sanctum::actingAs($owner);

        $this->putJson("/api/v1/startups/{$project->id}/metrics", ['metrics'=>[
            ['metric_key'=>'registered_users','value'=>1250,'unit'=>'users','recorded_at'=>now()->toISOString(),'is_public'=>true],
            ['metric_key'=>'monthly_active_users','value'=>700,'unit'=>'users','recorded_at'=>now()->toISOString(),'is_public'=>true],
        ]])->assertOk();
        $this->assertDatabaseHas('startup_projects',['id'=>$project->id,'registered_users'=>1250,'monthly_active_users'=>700]);

        $this->putJson("/api/v1/startups/{$project->id}/financials", ['financials'=>[
            ['period_type'=>'monthly','period_start'=>'2026-07-01','period_end'=>'2026-07-31','currency'=>'usd','revenue'=>20000,'cost_of_goods_sold'=>4000,'operating_expenses'=>12000,'burn_rate'=>6000,'runway_months'=>14,'visibility'=>'private','is_audited'=>false],
        ]])->assertOk()->assertJsonPath('data.financials.0.currency','USD');
        $this->assertDatabaseHas('startup_projects',['id'=>$project->id,'monthly_revenue'=>'20000.00','monthly_expenses'=>'12000.00']);
    }
}
