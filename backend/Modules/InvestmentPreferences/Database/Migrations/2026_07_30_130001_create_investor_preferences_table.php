<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investor_preferences', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id');
            $table->decimal('available_amount', 18, 2)->nullable();
            $table->char('currency', 3)->default('USD');
            $table->decimal('min_investment_per_project', 18, 2)->nullable();
            $table->decimal('max_investment_per_project', 18, 2)->nullable();
            $table->unsignedSmallInteger('target_projects_count')->nullable();
            $table->decimal('remaining_amount', 18, 2)->nullable();
            $table->string('investment_frequency', 24)->nullable();
            $table->boolean('can_co_invest')->default(true);
            $table->boolean('can_lead_round')->default(false);
            $table->boolean('needs_co_investors')->default(false);
            $table->boolean('accepts_remote_projects')->default(true);
            $table->boolean('accepts_international_projects')->default(false);
            $table->unsignedSmallInteger('preferred_team_size_min')->nullable();
            $table->unsignedSmallInteger('preferred_team_size_max')->nullable();
            $table->unsignedTinyInteger('min_completion_percentage')->default(0);
            $table->decimal('min_annual_revenue', 18, 2)->nullable();
            $table->unsignedInteger('min_customers')->nullable();
            $table->decimal('min_growth_rate', 8, 2)->nullable();
            $table->boolean('requires_mvp')->default(false);
            $table->boolean('requires_sales')->default(false);
            $table->boolean('requires_registered_company')->default(false);
            $table->decimal('target_ownership_percentage', 5, 2)->nullable();
            $table->decimal('min_ownership_percentage', 5, 2)->nullable();
            $table->decimal('max_ownership_percentage', 5, 2)->nullable();
            $table->boolean('ownership_negotiable')->default(true);
            $table->decimal('min_valuation', 18, 2)->nullable();
            $table->decimal('max_valuation', 18, 2)->nullable();
            $table->string('risk_level', 16)->nullable();
            $table->unsignedSmallInteger('expected_payback_months')->nullable();
            $table->unsignedTinyInteger('expected_holding_years')->nullable();
            $table->decimal('expected_return_percentage', 8, 2)->nullable();
            $table->string('exit_strategy', 32)->nullable();
            $table->boolean('cares_about_impact')->default(false);
            $table->boolean('board_seat_required')->default(false);
            $table->boolean('voting_rights_required')->default(false);
            $table->boolean('decision_participation_required')->default(false);
            $table->boolean('offers_mentorship')->default(false);
            $table->boolean('offers_network_access')->default(false);
            $table->boolean('offers_technical_support')->default(false);
            $table->boolean('offers_marketing_support')->default(false);
            $table->boolean('offers_legal_support')->default(false);
            $table->boolean('exclude_without_mvp')->default(false);
            $table->boolean('exclude_without_sales')->default(false);
            $table->boolean('exclude_above_budget')->default(true);
            $table->boolean('exclude_below_ownership')->default(false);
            $table->boolean('exclude_non_negotiable')->default(false);
            $table->boolean('exclude_unregistered_company')->default(false);
            $table->json('excluded_risk_levels')->nullable();
            $table->unsignedTinyInteger('completion_percentage')->default(0);
            $table->timestamps();

            $table->unique('user_id', 'investor_preferences_user_uq');
            $table->index(['currency', 'risk_level'], 'investor_preferences_search_idx');
            $table->foreign('user_id', 'investor_preferences_user_fk')
                ->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investor_preferences');
    }
};
