<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_matches', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('startup_project_id');
            $table->foreignId('investor_user_id');
            $table->foreignId('investor_preference_id')->nullable();
            $table->decimal('score', 5, 2)->default(0);
            $table->boolean('is_eligible')->default(true);
            $table->boolean('has_exclusions')->default(false);
            $table->json('exclusion_reasons')->nullable();
            $table->json('strengths')->nullable();
            $table->json('weaknesses')->nullable();
            $table->json('suggestions')->nullable();
            $table->string('algorithm_version', 40)->default('weighted-v1');
            $table->timestamp('calculated_at');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['startup_project_id', 'investor_user_id'],
                'project_matches_project_investor_uq'
            );
            $table->index(['investor_user_id', 'is_eligible', 'score'], 'project_matches_investor_score_idx');
            $table->index(['startup_project_id', 'is_eligible', 'score'], 'project_matches_project_score_idx');
            $table->index(['algorithm_version', 'calculated_at'], 'project_matches_version_date_idx');

            $table->foreign('startup_project_id', 'project_matches_project_fk')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->foreign('investor_user_id', 'project_matches_investor_fk')
                ->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('investor_preference_id', 'project_matches_preference_fk')
                ->references('id')->on('investor_preferences')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_matches');
    }
};
