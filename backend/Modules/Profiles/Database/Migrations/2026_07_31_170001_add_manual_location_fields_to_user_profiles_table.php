<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_profiles', function (Blueprint $table): void {
            $table->string('location_input_mode', 20)->default('manual')->after('city_id');
            $table->string('nationality_text', 120)->nullable()->after('location_input_mode');
            $table->string('residence_country_text', 120)->nullable()->after('nationality_text');
            $table->string('region_text', 160)->nullable()->after('residence_country_text');
            $table->string('city_text', 160)->nullable()->after('region_text');
            $table->string('postal_code', 32)->nullable()->after('city_text');
        });
    }

    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table): void {
            $table->dropColumn([
                'location_input_mode',
                'nationality_text',
                'residence_country_text',
                'region_text',
                'city_text',
                'postal_code',
            ]);
        });
    }
};
