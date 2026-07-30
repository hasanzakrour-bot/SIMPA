<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investor_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id');
            $table->string('investor_type', 48)->nullable();
            $table->text('investor_bio')->nullable();
            $table->unsignedSmallInteger('investment_years_experience')->nullable();
            $table->json('expertise_areas')->nullable();
            $table->json('languages')->nullable();
            $table->decimal('total_investment_capacity', 18, 2)->nullable();
            $table->char('capacity_currency', 3)->nullable();
            $table->boolean('represents_organization')->default(false);
            $table->unsignedTinyInteger('completion_percentage')->default(0);
            $table->timestamps();

            $table->unique('user_id', 'investor_profiles_user_uq');
            $table->index('investor_type', 'investor_profiles_type_idx');
            $table->foreign('user_id', 'investor_profiles_user_fk')
                ->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investor_profiles');
    }
};
