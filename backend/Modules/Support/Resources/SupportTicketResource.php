<?php

declare(strict_types=1);

namespace Modules\Support\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class SupportTicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'category' => $this->category->value,
            'priority' => $this->priority->value,
            'status' => $this->status->value,
            'subject' => $this->subject,
            'requester' => $this->whenLoaded('requester', fn (): array => [
                'id' => $this->requester->id, 'name' => $this->requester->name, 'email' => $this->requester->email,
            ]),
            'assignee' => $this->whenLoaded('assignee', fn (): ?array => $this->assignee === null ? null : [
                'id' => $this->assignee->id, 'name' => $this->assignee->name, 'email' => $this->assignee->email,
            ]),
            'messages_count' => $this->whenCounted('messages'),
            'messages' => SupportMessageResource::collection($this->whenLoaded('messages')),
            'last_message_at' => $this->last_message_at?->toISOString(),
            'resolved_at' => $this->resolved_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
