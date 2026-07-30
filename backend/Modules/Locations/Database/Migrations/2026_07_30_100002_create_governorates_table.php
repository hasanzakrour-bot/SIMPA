<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('governorates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('country_id');
            $table->string('code', 40)->nullable();
            $table->string('name_ar', 120);
            $table->string('name_en', 120);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('country_id', 'gov_country_fk')
                ->references('id')->on('countries')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->unique(['country_id', 'name_en'], 'gov_country_name_uq');
            $table->index(['country_id', 'is_active'], 'gov_country_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('governorates');
    }
};
