<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Modules\Verification\Models\IdentityVerification;
use Tests\TestCase;

final class VerificationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_submit_and_reviewer_can_verify_request(): void
    {
        Storage::fake('local');
        $this->seed(RolePermissionSeeder::class);

        $owner = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $owner->assignRole(UserRole::STARTUP_OWNER->value);

        Sanctum::actingAs($owner);

        $upload = $this->postJson('/api/v1/verifications/identity/documents', [
            'document_type' => 'passport',
            'file' => UploadedFile::fake()->create('passport.pdf', 200, 'application/pdf'),
        ]);

        $upload->assertCreated()->assertJsonPath('success', true);

        $this->postJson('/api/v1/verifications/identity/submit', [
            'metadata' => ['notes' => 'Identity verification request'],
        ])->assertOk()->assertJsonPath('data.status', 'pending');

        $verification = IdentityVerification::query()->firstOrFail();

        $reviewer = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $reviewer->assignRole(UserRole::REVIEWER->value);
        Sanctum::actingAs($reviewer);

        $this->postJson("/api/v1/admin/verifications/{$verification->id}/review", [
            'status' => 'verified',
        ])->assertOk()->assertJsonPath('data.status', 'verified');

        $this->assertDatabaseHas('identity_verifications', [
            'id' => $verification->id,
            'status' => 'verified',
            'reviewer_id' => $reviewer->id,
        ]);
    }

    public function test_unrelated_user_cannot_download_private_document(): void
    {
        Storage::fake('local');
        $this->seed(RolePermissionSeeder::class);

        $owner = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $owner->assignRole(UserRole::STARTUP_OWNER->value);
        Sanctum::actingAs($owner);

        $documentId = $this->postJson('/api/v1/verifications/identity/documents', [
            'document_type' => 'passport',
            'file' => UploadedFile::fake()->create('passport.pdf', 200, 'application/pdf'),
        ])->json('data.id');

        $other = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $other->assignRole(UserRole::INVESTOR->value);
        Sanctum::actingAs($other);

        $this->get("/api/v1/verifications/documents/{$documentId}/download")
            ->assertForbidden();
    }
}
