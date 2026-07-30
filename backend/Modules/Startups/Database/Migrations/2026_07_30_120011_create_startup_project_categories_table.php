<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_project_categories', function (Blueprint $table): void {
            $table->foreignId('startup_project_id');
            $table->foreignId('startup_category_id');
            $table->timestamps();

            $table->primary(['startup_project_id', 'startup_category_id'], 'pk_startup_project_categories');
            $table->foreign('startup_project_id', 'fk_sp_categories_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->foreign('startup_category_id', 'fk_sp_categories_category')
                ->references('id')->on('startup_categories')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_project_categories');
    }
};
