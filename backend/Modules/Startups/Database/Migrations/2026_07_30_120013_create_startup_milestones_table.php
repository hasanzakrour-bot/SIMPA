<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_milestones', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('startup_project_id');
            $table->string('title', 190);
            $table->text('description')->nullable();
            $table->date('target_date')->nullable();
            $table->date('completed_at')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('startup_project_id', 'fk_startup_milestones_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->index(['startup_project_id', 'is_completed'], 'idx_startup_milestones_project_done');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_milestones');
    }
};
