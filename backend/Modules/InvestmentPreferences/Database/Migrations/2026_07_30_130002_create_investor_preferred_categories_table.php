<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investor_preferred_categories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('investor_preference_id');
            $table->foreignId('startup_category_id');
            $table->unsignedTinyInteger('priority')->default(1);
            $table->timestamps();
            $table->unique(['investor_preference_id', 'startup_category_id'], 'inv_pref_categories_uq');
            $table->foreign('investor_preference_id', 'inv_pref_categories_pref_fk')->references('id')->on('investor_preferences')->cascadeOnDelete();
            $table->foreign('startup_category_id', 'inv_pref_categories_category_fk')->references('id')->on('startup_categories')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investor_preferred_categories');
    }
};
