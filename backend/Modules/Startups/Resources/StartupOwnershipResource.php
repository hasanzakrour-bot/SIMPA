<?php

declare(strict_types=1);

namespace Modules\Startups\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupOwnershipResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'holder_user_id' => $this->holder_user_id,
            'holder_name' => $this->holder_name,
            'holder_type' => $this->holder_type->value,
            'ownership_percentage' => (float) $this->ownership_percentage,
            'shares_count' => $this->shares_count,
            'share_class' => $this->share_class,
            'has_voting_rights' => $this->has_voting_rights,
            'has_board_seat' => $this->has_board_seat,
            'acquired_at' => $this->acquired_at?->toDateString(),
            'notes' => $this->notes,
        ];
    }
}
