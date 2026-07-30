<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table): void {
            $table->id();
            $table->char('iso2', 2);
            $table->char('iso3', 3)->nullable();
            $table->string('name_ar', 120);
            $table->string('name_en', 120);
            $table->string('phone_code', 12)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('iso2', 'countries_iso2_uq');
            $table->unique('iso3', 'countries_iso3_uq');
            $table->index(['is_active', 'name_en'], 'countries_active_name_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
