<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startup_owner_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id');
            $table->string('working_commitment', 32)->nullable();
            $table->unsignedTinyInteger('commitment_percentage')->nullable();
            $table->boolean('can_relocate')->default(false);
            $table->json('skills')->nullable();
            $table->json('previous_projects')->nullable();
            $table->json('previous_companies')->nullable();
            $table->unsignedTinyInteger('completion_percentage')->default(0);
            $table->timestamps();

            $table->unique('user_id', 'startup_owner_profiles_user_uq');
            $table->foreign('user_id', 'startup_owner_profiles_user_fk')
                ->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startup_owner_profiles');
    }
};
