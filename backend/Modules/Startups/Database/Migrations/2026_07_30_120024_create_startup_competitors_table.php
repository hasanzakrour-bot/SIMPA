<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_competitors', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('startup_project_id');
            $table->string('name', 180);
            $table->string('competitor_type', 24);
            $table->string('website_url')->nullable();
            $table->text('strengths')->nullable();
            $table->text('weaknesses')->nullable();
            $table->text('differentiation')->nullable();
            $table->decimal('estimated_market_share', 8, 2)->nullable();
            $table->boolean('is_public')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('startup_project_id', 'fk_st_comp_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->index(['startup_project_id', 'competitor_type'], 'idx_st_comp_project_type');
        });
    }
    public function down(): void { Schema::dropIfExists('startup_competitors'); }
};
