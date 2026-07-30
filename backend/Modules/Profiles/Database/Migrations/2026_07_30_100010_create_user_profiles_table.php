<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('nationality_country_id')->nullable();
            $table->foreignId('residence_country_id')->nullable();
            $table->foreignId('governorate_id')->nullable();
            $table->foreignId('city_id')->nullable();
            $table->string('avatar_path')->nullable();
            $table->string('phone_country_code', 12)->nullable();
            $table->string('phone_number', 32)->nullable();
            $table->string('general_address', 255)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('job_title', 120)->nullable();
            $table->text('bio')->nullable();
            $table->unsignedSmallInteger('years_experience')->nullable();
            $table->string('linkedin_url', 500)->nullable();
            $table->string('website_url', 500)->nullable();
            $table->char('preferred_language', 2)->default('ar');
            $table->json('communication_preferences')->nullable();
            $table->unsignedTinyInteger('completion_percentage')->default(0);
            $table->timestamp('phone_verified_at')->nullable();
            $table->timestamps();

            $table->unique('user_id', 'user_profiles_user_uq');
            $table->index(['residence_country_id', 'governorate_id'], 'user_profiles_location_idx');
            $table->foreign('user_id', 'user_profiles_user_fk')
                ->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('nationality_country_id', 'user_profiles_nat_country_fk')
                ->references('id')->on('countries')->nullOnDelete();
            $table->foreign('residence_country_id', 'user_profiles_res_country_fk')
                ->references('id')->on('countries')->nullOnDelete();
            $table->foreign('governorate_id', 'user_profiles_governorate_fk')
                ->references('id')->on('governorates')->nullOnDelete();
            $table->foreign('city_id', 'user_profiles_city_fk')
                ->references('id')->on('cities')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
