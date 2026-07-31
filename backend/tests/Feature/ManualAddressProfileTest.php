<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class ManualAddressProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_save_a_fully_manual_address_without_location_seed_options(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $user->assignRole(UserRole::STARTUP_OWNER->value);
        Sanctum::actingAs($user);

        $this->patchJson('/api/v1/profile', [
            'location_input_mode' => 'manual',
            'nationality_text' => 'Syrian',
            'residence_country_text' => 'Germany',
            'region_text' => 'Berlin',
            'city_text' => 'Berlin',
            'postal_code' => '10115',
            'general_address' => 'Invalidenstrasse 117, Mitte',
            'phone_country_code' => '+49',
            'phone_number' => '15123456789',
            'job_title' => 'Founder',
            'bio' => 'Founder building an investment technology platform.',
            'years_experience' => 5,
            'preferred_language' => 'ar',
        ])->assertOk()
            ->assertJsonPath('data.location_input_mode', 'manual')
            ->assertJsonPath('data.residence_country_text', 'Germany')
            ->assertJsonPath('data.city_text', 'Berlin');

        $this->assertDatabaseHas('user_profiles', [
            'user_id' => $user->id,
            'location_input_mode' => 'manual',
            'residence_country_text' => 'Germany',
            'region_text' => 'Berlin',
            'city_text' => 'Berlin',
            'postal_code' => '10115',
            'general_address' => 'Invalidenstrasse 117, Mitte',
            'residence_country_id' => null,
            'governorate_id' => null,
            'city_id' => null,
        ]);
    }
}
