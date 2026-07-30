<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investor_preferred_locations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('investor_preference_id');
            $table->foreignId('country_id');
            $table->foreignId('governorate_id')->nullable();
            $table->foreignId('city_id')->nullable();
            $table->unsignedTinyInteger('priority')->default(1);
            $table->timestamps();
            $table->unique(['investor_preference_id', 'country_id', 'governorate_id', 'city_id'], 'inv_pref_locations_uq');
            $table->foreign('investor_preference_id', 'inv_pref_locations_pref_fk')->references('id')->on('investor_preferences')->cascadeOnDelete();
            $table->foreign('country_id', 'inv_pref_locations_country_fk')->references('id')->on('countries')->cascadeOnDelete();
            $table->foreign('governorate_id', 'inv_pref_locations_gov_fk')->references('id')->on('governorates')->nullOnDelete();
            $table->foreign('city_id', 'inv_pref_locations_city_fk')->references('id')->on('cities')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investor_preferred_locations');
    }
};
