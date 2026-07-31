<?php

declare(strict_types=1);

namespace Modules\Support\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Support\Models\SupportMessage;

final class SupportMessageSent implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public bool $afterCommit = true;

    public function __construct(public SupportMessage $message) {}
    public function broadcastOn(): array { return [new PrivateChannel('support-ticket.'.$this->message->support_ticket_id)]; }
    public function broadcastAs(): string { return 'support.message.sent'; }
    public function broadcastWith(): array
    {
        $this->message->loadMissing('sender');
        return [
            'ticket_id' => $this->message->support_ticket_id,
            'message' => [
                'id' => $this->message->id,
                'body' => $this->message->body,
                'sender' => ['id' => $this->message->sender->id, 'name' => $this->message->sender->name],
                'created_at' => $this->message->created_at?->toISOString(),
            ],
        ];
    }
}
