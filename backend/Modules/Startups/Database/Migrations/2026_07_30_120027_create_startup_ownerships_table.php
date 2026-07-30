<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_ownerships', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('startup_project_id');
            $table->unsignedBigInteger('holder_user_id')->nullable();
            $table->string('holder_name', 180);
            $table->string('holder_type', 32);
            $table->decimal('ownership_percentage', 7, 4);
            $table->unsignedBigInteger('shares_count')->nullable();
            $table->string('share_class', 80)->nullable();
            $table->boolean('has_voting_rights')->default(true);
            $table->boolean('has_board_seat')->default(false);
            $table->date('acquired_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('startup_project_id', 'fk_st_owner_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->foreign('holder_user_id', 'fk_st_owner_user')
                ->references('id')->on('users')->nullOnDelete();
            $table->index(['startup_project_id', 'holder_type'], 'idx_st_owner_project_type');
        });
    }
    public function down(): void { Schema::dropIfExists('startup_ownerships'); }
};
