<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class SupportWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_creates_ticket_and_support_agent_manages_it(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole('startup_owner');
        $agent = User::factory()->create(['status' => 'active']);
        $agent->assignRole('support_agent');

        Sanctum::actingAs($user);
        $ticketId = $this->postJson('/api/v1/support/tickets', [
            'category' => 'technical', 'priority' => 'high', 'subject' => 'Unable to upload a pitch deck',
            'message' => 'The PDF upload stops before completing and I need assistance.',
        ])->assertCreated()->json('data.id');

        Sanctum::actingAs($agent);
        $this->patchJson("/api/v1/admin/support/tickets/{$ticketId}", [
            'assigned_to_user_id' => $agent->id, 'status' => 'in_progress',
        ])->assertOk()->assertJsonPath('data.status', 'in_progress');
        $this->postJson("/api/v1/admin/support/tickets/{$ticketId}/messages", ['body' => 'We are reviewing the upload logs.'])
            ->assertCreated();

        Sanctum::actingAs($user);
        $this->getJson("/api/v1/support/tickets/{$ticketId}")->assertOk()->assertJsonCount(2, 'data.messages');
    }
}
