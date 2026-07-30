<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\LocationSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\StartupCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;
use Modules\Categories\Models\StartupCategory;
use Modules\Locations\Models\Country;
use Modules\Startups\Enums\StartupStatus;
use Modules\Startups\Models\StartupProject;
use Tests\TestCase;

final class StartupProjectWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_complete_submit_and_admin_can_publish_project(): void
    {
        Notification::fake();
        $this->seed([RolePermissionSeeder::class, LocationSeeder::class, StartupCategorySeeder::class]);

        $owner = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $owner->assignRole(UserRole::STARTUP_OWNER->value);
        Sanctum::actingAs($owner);

        $category = StartupCategory::query()->firstOrFail();
        $country = Country::query()->where('iso2', 'SY')->firstOrFail();

        $create = $this->postJson('/api/v1/startups', [
            'name_ar' => 'منصة طبية ذكية',
            'name_en' => 'Smart Medical Platform',
            'project_type' => 'startup',
            'primary_category_id' => $category->id,
            'category_ids' => [$category->id],
            'tags' => ['HealthTech', 'AI'],
            'short_description' => 'منصة رقمية لتحسين إدارة الخدمات الطبية.',
        ])->assertCreated()->assertJsonPath('data.status', 'draft');

        $projectId = (int) $create->json('data.id');

        $this->patchJson("/api/v1/startups/{$projectId}/basic", [
            'country_id' => $country->id,
            'operating_scope' => 'regional',
            'legal_registration_status' => 'in_progress',
            'remote_work_supported' => true,
        ])->assertOk();

        $this->patchJson("/api/v1/startups/{$projectId}/problem-solution", [
            'problem_statement' => 'تشتت البيانات الطبية وصعوبة الوصول إليها.',
            'problem_audience' => 'المستشفيات والمرضى والأطباء.',
            'solution_description' => 'نظام موحد وآمن لإدارة العمليات الطبية.',
            'value_proposition' => 'تقليل الوقت والتكلفة وتحسين جودة القرار.',
        ])->assertOk();

        $this->patchJson("/api/v1/startups/{$projectId}/market", [
            'customer_type' => 'b2b',
            'target_audience' => 'المستشفيات والعيادات الخاصة.',
            'target_market_summary' => 'سوق إقليمي قابل للتوسع.',
            'go_to_market_strategy' => 'شراكات وتجارب Pilot.',
        ])->assertOk();

        $this->patchJson("/api/v1/startups/{$projectId}/traction", [
            'stage' => 'mvp',
            'completion_percentage' => 70,
            'registered_users' => 100,
            'monthly_active_users' => 60,
            'paying_customers' => 5,
        ])->assertOk();

        $this->patchJson("/api/v1/startups/{$projectId}/business-model", [
            'revenue_model' => 'اشتراك شهري SaaS',
            'pricing_summary' => 'خطط حسب حجم المنشأة.',
            'monthly_revenue' => 5000,
            'financials_private' => true,
        ])->assertOk();

        $this->putJson("/api/v1/startups/{$projectId}/funding", [
            'amount_requested' => 200000,
            'currency' => 'USD',
            'minimum_investment' => 50000,
            'maximum_investment' => 200000,
            'round_type' => 'seed',
            'equity_offered_percentage' => 15,
            'equity_negotiable' => true,
            'minimum_equity_percentage' => 10,
            'maximum_equity_percentage' => 20,
            'accepts_multiple_investors' => true,
            'maximum_investors' => 4,
        ])->assertOk();

        $this->putJson("/api/v1/startups/{$projectId}/funding/allocations", [
            'allocations' => [
                ['category' => 'product_development', 'percentage' => 40],
                ['category' => 'salaries', 'percentage' => 30],
                ['category' => 'marketing', 'percentage' => 20],
                ['category' => 'reserve', 'percentage' => 10],
            ],
        ])->assertOk()->assertJsonPath('data.profile_completion_score', 100);

        $this->postJson("/api/v1/startups/{$projectId}/submit")
            ->assertOk()
            ->assertJsonPath('data.status', StartupStatus::PENDING_REVIEW->value);

        $reviewer = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $reviewer->assignRole(UserRole::REVIEWER->value);
        Sanctum::actingAs($reviewer);

        $this->postJson("/api/v1/admin/startups/{$projectId}/review", [
            'status' => 'approved',
            'review_notes' => 'المشروع مكتمل ومناسب للنشر.',
        ])->assertOk()->assertJsonPath('data.status', 'approved');

        $admin = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $admin->assignRole(UserRole::SUPER_ADMIN->value);
        Sanctum::actingAs($admin);

        $publish = $this->postJson("/api/v1/admin/startups/{$projectId}/publish")
            ->assertOk()
            ->assertJsonPath('data.status', 'published');

        $slug = $publish->json('data.slug');
        $this->getJson("/api/v1/projects/{$slug}")
            ->assertOk()
            ->assertJsonPath('data.id', $projectId);

        $this->assertDatabaseHas('startup_status_histories', [
            'startup_project_id' => $projectId,
            'to_status' => 'published',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_user_id' => $admin->id,
            'action' => 'startup.published',
        ]);
    }
}
