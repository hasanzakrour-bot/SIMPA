<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_projects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('owner_user_id');
            $table->foreignId('primary_category_id')->nullable();
            $table->foreignId('country_id')->nullable();
            $table->foreignId('governorate_id')->nullable();
            $table->foreignId('city_id')->nullable();
            $table->foreignId('reviewed_by')->nullable();

            $table->string('name_ar', 180);
            $table->string('name_en', 180)->nullable();
            $table->string('slug', 210)->nullable();
            $table->string('tagline', 220)->nullable();
            $table->text('short_description')->nullable();
            $table->longText('detailed_description')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('cover_path')->nullable();
            $table->date('started_at')->nullable();
            $table->string('project_type', 40);
            $table->string('legal_registration_status', 30)->default('not_registered');
            $table->string('legal_company_name', 190)->nullable();
            $table->string('commercial_registration_number', 120)->nullable();
            $table->string('website_url')->nullable();
            $table->string('pitch_video_url')->nullable();
            $table->unsignedInteger('pitch_video_duration_seconds')->nullable();
            $table->string('presentation_language', 10)->default('ar');

            $table->longText('problem_statement')->nullable();
            $table->longText('problem_audience')->nullable();
            $table->longText('problem_size')->nullable();
            $table->longText('solution_description')->nullable();
            $table->longText('solution_workflow')->nullable();
            $table->longText('value_proposition')->nullable();
            $table->longText('competitive_advantage')->nullable();
            $table->longText('defensibility')->nullable();
            $table->longText('current_alternatives')->nullable();
            $table->longText('impact_summary')->nullable();

            $table->string('customer_type', 20)->nullable();
            $table->longText('target_audience')->nullable();
            $table->longText('target_market_summary')->nullable();
            $table->boolean('international_expansion')->default(false);
            $table->decimal('tam', 18, 2)->nullable();
            $table->decimal('sam', 18, 2)->nullable();
            $table->decimal('som', 18, 2)->nullable();
            $table->longText('go_to_market_strategy')->nullable();
            $table->longText('customer_acquisition_channels')->nullable();

            $table->string('stage', 40)->default('idea');
            $table->unsignedTinyInteger('completion_percentage')->default(0);
            $table->longText('completed_work')->nullable();
            $table->longText('remaining_work')->nullable();
            $table->date('expected_launch_date')->nullable();
            $table->unsignedBigInteger('registered_users')->default(0);
            $table->unsignedBigInteger('monthly_active_users')->default(0);
            $table->unsignedBigInteger('paying_customers')->default(0);
            $table->decimal('growth_rate', 8, 2)->nullable();
            $table->decimal('retention_rate', 8, 2)->nullable();
            $table->decimal('churn_rate', 8, 2)->nullable();
            $table->unsignedBigInteger('downloads_count')->default(0);
            $table->unsignedBigInteger('transactions_count')->default(0);

            $table->string('revenue_model', 180)->nullable();
            $table->longText('revenue_sources')->nullable();
            $table->longText('pricing_summary')->nullable();
            $table->decimal('monthly_revenue', 18, 2)->nullable();
            $table->decimal('annual_revenue', 18, 2)->nullable();
            $table->decimal('monthly_expenses', 18, 2)->nullable();
            $table->decimal('burn_rate', 18, 2)->nullable();
            $table->unsignedSmallInteger('runway_months')->nullable();
            $table->boolean('financials_private')->default(true);

            $table->string('operating_scope', 20)->default('local');
            $table->boolean('physical_headquarters_required')->default(false);
            $table->boolean('remote_work_supported')->default(true);
            $table->string('headquarters_location')->nullable();
            $table->longText('expansion_regions')->nullable();

            $table->string('status', 40)->default('draft');
            $table->unsignedTinyInteger('profile_completion_score')->default(0);
            $table->unsignedInteger('workflow_version')->default(1);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->longText('review_notes')->nullable();
            $table->longText('changes_requested')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('funded_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('owner_user_id', 'fk_startup_projects_owner')
                ->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('primary_category_id', 'fk_startup_projects_primary_cat')
                ->references('id')->on('startup_categories')->nullOnDelete();
            $table->foreign('country_id', 'fk_startup_projects_country')
                ->references('id')->on('countries')->nullOnDelete();
            $table->foreign('governorate_id', 'fk_startup_projects_governorate')
                ->references('id')->on('governorates')->nullOnDelete();
            $table->foreign('city_id', 'fk_startup_projects_city')
                ->references('id')->on('cities')->nullOnDelete();
            $table->foreign('reviewed_by', 'fk_startup_projects_reviewer')
                ->references('id')->on('users')->nullOnDelete();

            $table->unique('slug', 'uq_startup_projects_slug');
            $table->index(['owner_user_id', 'status'], 'idx_startup_projects_owner_status');
            $table->index(['status', 'published_at'], 'idx_startup_projects_status_publish');
            $table->index(['primary_category_id', 'stage'], 'idx_startup_projects_cat_stage');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_projects');
    }
};
