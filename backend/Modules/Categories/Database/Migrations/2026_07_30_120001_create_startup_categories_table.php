<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_categories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('parent_id')->nullable();
            $table->string('name_ar', 120);
            $table->string('name_en', 120);
            $table->string('slug', 140)->unique('uq_startup_categories_slug');
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->string('icon', 100)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('parent_id', 'fk_startup_categories_parent')
                ->references('id')->on('startup_categories')->nullOnDelete();
            $table->index(['parent_id', 'is_active'], 'idx_startup_categories_parent_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_categories');
    }
};
