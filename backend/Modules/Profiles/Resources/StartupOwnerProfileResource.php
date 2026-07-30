<?php

declare(strict_types=1);

namespace Modules\Profiles\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupOwnerProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'working_commitment' => $this->working_commitment?->value ?? $this->working_commitment,
            'commitment_percentage' => $this->commitment_percentage,
            'can_relocate' => $this->can_relocate,
            'skills' => $this->skills,
            'previous_projects' => $this->previous_projects,
            'previous_companies' => $this->previous_companies,
            'completion_percentage' => $this->completion_percentage,
        ];
    }
}
