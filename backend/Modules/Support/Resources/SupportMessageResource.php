<?php

declare(strict_types=1);

namespace Modules\Support\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class SupportMessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'body' => $this->body,
            'is_internal' => (bool) $this->is_internal,
            'sender' => $this->whenLoaded('sender', fn (): array => [
                'id' => $this->sender->id,
                'name' => $this->sender->name,
                'roles' => $this->sender->getRoleNames()->values(),
            ]),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
