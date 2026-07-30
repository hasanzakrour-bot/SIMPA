<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('country_id');
            $table->foreignId('governorate_id');
            $table->string('name_ar', 120);
            $table->string('name_en', 120);
            $table->string('postal_code', 24)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('country_id', 'cities_country_fk')
                ->references('id')->on('countries')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('governorate_id', 'cities_governorate_fk')
                ->references('id')->on('governorates')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->unique(['governorate_id', 'name_en'], 'cities_gov_name_uq');
            $table->index(['country_id', 'is_active'], 'cities_country_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
