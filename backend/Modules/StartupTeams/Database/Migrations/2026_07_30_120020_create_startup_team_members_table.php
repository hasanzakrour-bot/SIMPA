<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_team_members', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('startup_project_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('invited_by');
            $table->string('full_name', 180);
            $table->string('email', 190);
            $table->string('phone', 40)->nullable();
            $table->string('job_title', 160);
            $table->string('project_role', 160);
            $table->unsignedSmallInteger('experience_years')->nullable();
            $table->text('experience_summary')->nullable();
            $table->json('skills')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->decimal('ownership_percentage', 5, 2)->default(0);
            $table->boolean('is_full_time')->default(false);
            $table->date('joined_at')->nullable();
            $table->text('bio')->nullable();
            $table->string('status', 24)->default('invited');
            $table->json('permissions')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('startup_project_id', 'fk_st_team_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->foreign('user_id', 'fk_st_team_user')
                ->references('id')->on('users')->nullOnDelete();
            $table->foreign('invited_by', 'fk_st_team_inviter')
                ->references('id')->on('users')->cascadeOnDelete();
            $table->unique(['startup_project_id', 'email'], 'uq_st_team_project_email');
            $table->index(['startup_project_id', 'status'], 'idx_st_team_project_status');
            $table->index(['user_id', 'status'], 'idx_st_team_user_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_team_members');
    }
};
