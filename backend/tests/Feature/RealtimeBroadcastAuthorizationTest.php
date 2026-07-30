<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Modules\Conversations\Models\Conversation;
use Modules\Conversations\Models\ConversationParticipant;
use Tests\Support\CreatesInvestmentWorkflowFixtures;
use Tests\TestCase;

final class RealtimeBroadcastAuthorizationTest extends TestCase
{
    use RefreshDatabase;
    use CreatesInvestmentWorkflowFixtures;

    public function test_only_conversation_participants_can_authorize_private_channel(): void
    {
        $owner = $this->workflowUser('startup_owner');
        $investor = $this->workflowUser('investor');
        $outsider = $this->workflowUser('investor');
        $project = $this->publishedProject($owner);

        $conversation = Conversation::query()->create([
            'startup_project_id' => $project->id,
            'status' => 'active',
            'last_message_at' => now(),
        ]);

        ConversationParticipant::query()->create([
            'conversation_id' => $conversation->id,
            'user_id' => $owner->id,
        ]);
        ConversationParticipant::query()->create([
            'conversation_id' => $conversation->id,
            'user_id' => $investor->id,
        ]);

        Sanctum::actingAs($investor);
        $this->postJson('/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => 'private-conversation.'.$conversation->id,
        ])->assertOk()->assertJsonStructure(['auth']);

        Sanctum::actingAs($outsider);
        $this->postJson('/broadcasting/auth', [
            'socket_id' => '123.456',
            'channel_name' => 'private-conversation.'.$conversation->id,
        ])->assertForbidden();
    }
}
