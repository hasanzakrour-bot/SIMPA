<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_tags', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 80);
            $table->string('slug', 90)->unique('uq_startup_tags_slug');
            $table->timestamps();
        });

        Schema::create('startup_project_tags', function (Blueprint $table): void {
            $table->foreignId('startup_project_id');
            $table->foreignId('startup_tag_id');
            $table->timestamps();

            $table->primary(['startup_project_id', 'startup_tag_id'], 'pk_startup_project_tags');
            $table->foreign('startup_project_id', 'fk_sp_tags_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->foreign('startup_tag_id', 'fk_sp_tags_tag')
                ->references('id')->on('startup_tags')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_project_tags');
        Schema::dropIfExists('startup_tags');
    }
};
