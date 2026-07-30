<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_metrics', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('startup_project_id');
            $table->string('metric_key', 80);
            $table->string('label', 180)->nullable();
            $table->decimal('value', 20, 4);
            $table->string('unit', 40)->nullable();
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->timestamp('recorded_at');
            $table->boolean('is_public')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('startup_project_id', 'fk_st_metrics_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->index(['startup_project_id', 'metric_key'], 'idx_st_metrics_project_key');
            $table->index(['startup_project_id', 'recorded_at'], 'idx_st_metrics_project_date');
        });
    }
    public function down(): void { Schema::dropIfExists('startup_metrics'); }
};
