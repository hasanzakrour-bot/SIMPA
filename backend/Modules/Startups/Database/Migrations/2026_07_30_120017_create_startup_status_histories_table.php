<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_status_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('startup_project_id');
            $table->foreignId('actor_user_id')->nullable();
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->text('reason')->nullable();
            $table->longText('metadata')->nullable();
            $table->timestamp('created_at');

            $table->foreign('startup_project_id', 'fk_startup_histories_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->foreign('actor_user_id', 'fk_startup_histories_actor')
                ->references('id')->on('users')->nullOnDelete();
            $table->index(['startup_project_id', 'created_at'], 'idx_startup_histories_project_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_status_histories');
    }
};
