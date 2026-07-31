<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_project_links', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('startup_project_id')->constrained('startup_projects', 'id', 'spl_project_fk')->cascadeOnDelete();
            $table->string('type', 40)->default('other');
            $table->string('title', 140);
            $table->string('url', 2048);
            $table->boolean('is_public')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['startup_project_id', 'sort_order'], 'spl_project_order_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('startup_project_links'); }
};
