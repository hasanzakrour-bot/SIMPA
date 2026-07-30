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
use Modules\Startups\Models\StartupProject;
use Tests\TestCase;

final class StartupDocumentSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unrelated_user_cannot_download_private_startup_document(): void
    {
        Storage::fake('local');
        $this->seed(RolePermissionSeeder::class);

        $owner = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $owner->assignRole(UserRole::STARTUP_OWNER->value);
        Sanctum::actingAs($owner);

        $project = StartupProject::factory()->create(['owner_user_id' => $owner->id]);
        $upload = $this->postJson("/api/v1/startups/{$project->id}/documents", [
            'file' => UploadedFile::fake()->create('pitch-deck.pdf', 500, 'application/pdf'),
            'type' => 'pitch_deck',
            'name' => 'Pitch Deck',
            'privacy_level' => 'private',
            'is_downloadable' => true,
        ])->assertCreated();

        $documentId = (int) $upload->json('data.id');

        $investor = User::factory()->create(['status' => AccountStatus::ACTIVE]);
        $investor->assignRole(UserRole::INVESTOR->value);
        Sanctum::actingAs($investor);

        $this->get("/api/v1/startup-documents/{$documentId}/download")
            ->assertForbidden();
    }
}
