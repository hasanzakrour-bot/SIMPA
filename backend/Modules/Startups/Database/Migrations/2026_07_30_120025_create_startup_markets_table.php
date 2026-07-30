<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_markets', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('startup_project_id');
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('governorate_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->string('market_name', 180);
            $table->string('entry_type', 24);
            $table->string('customer_segment', 180)->nullable();
            $table->decimal('estimated_size', 20, 2)->nullable();
            $table->char('currency', 3)->nullable();
            $table->unsignedTinyInteger('priority')->default(1);
            $table->text('entry_strategy')->nullable();
            $table->string('status', 80)->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamps();

            $table->foreign('startup_project_id', 'fk_st_markets_project')
                ->references('id')->on('startup_projects')->cascadeOnDelete();
            $table->foreign('country_id', 'fk_st_markets_country')
                ->references('id')->on('countries')->nullOnDelete();
            $table->foreign('governorate_id', 'fk_st_markets_gov')
                ->references('id')->on('governorates')->nullOnDelete();
            $table->foreign('city_id', 'fk_st_markets_city')
                ->references('id')->on('cities')->nullOnDelete();
            $table->index(['startup_project_id', 'entry_type'], 'idx_st_markets_project_type');
        });
    }
    public function down(): void { Schema::dropIfExists('startup_markets'); }
};
