<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 64);
            $table->string('label_ar', 160);
            $table->string('label_en', 160);
            $table->decimal('weight', 5, 2);
            $table->boolean('is_enabled')->default(true);
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->json('configuration')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();

            $table->unique('key', 'match_settings_key_uq');
            $table->index(['is_enabled', 'sort_order'], 'match_settings_enabled_sort_idx');
            $table->foreign('updated_by', 'match_settings_updated_by_fk')
                ->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_settings');
    }
};
