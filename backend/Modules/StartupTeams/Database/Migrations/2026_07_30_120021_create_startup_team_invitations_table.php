<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_team_invitations', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('startup_project_id');
            $table->unsignedBigInteger('startup_team_member_id');
            $table->unsignedBigInteger('invited_by');
            $table->string('email', 190);
            $table->char('token_hash', 64);
            $table->timestamp('expires_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->foreign('startup_project_id', 'fk_st_inv_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->foreign('startup_team_member_id', 'fk_st_inv_member')
                ->references('id')->on('startup_team_members')->cascadeOnDelete();
            $table->foreign('invited_by', 'fk_st_inv_inviter')
                ->references('id')->on('users')->cascadeOnDelete();
            $table->unique('token_hash', 'uq_st_inv_token_hash');
            $table->index(['startup_project_id', 'email'], 'idx_st_inv_project_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_team_invitations');
    }
};
