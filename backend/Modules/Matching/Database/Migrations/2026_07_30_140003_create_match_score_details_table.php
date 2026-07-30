<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_score_details', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_match_id');
            $table->string('criterion_key', 64);
            $table->decimal('raw_score', 5, 2);
            $table->decimal('weight', 5, 2);
            $table->decimal('weighted_score', 7, 4);
            $table->string('status', 24);
            $table->text('explanation_ar')->nullable();
            $table->text('explanation_en')->nullable();
            $table->json('evidence')->nullable();
            $table->timestamps();

            $table->unique(['project_match_id', 'criterion_key'], 'match_score_details_match_key_uq');
            $table->index(['criterion_key', 'raw_score'], 'match_score_details_key_score_idx');
            $table->foreign('project_match_id', 'match_score_details_match_fk')
                ->references('id')->on('project_matches')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_score_details');
    }
};
