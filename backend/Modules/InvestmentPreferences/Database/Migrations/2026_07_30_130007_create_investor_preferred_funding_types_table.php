<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investor_preferred_funding_types', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('investor_preference_id');
            $table->string('funding_type', 48);
            $table->unsignedTinyInteger('priority')->default(1);
            $table->timestamps();
            $table->unique(['investor_preference_id', 'funding_type'], 'inv_pref_funding_types_uq');
            $table->foreign('investor_preference_id', 'inv_pref_funding_pref_fk')->references('id')->on('investor_preferences')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investor_preferred_funding_types');
    }
};
