<?php

declare(strict_types=1);

namespace Modules\AdminTeam\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class AdminTeamMemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'status' => $this->status?->value ?? $this->status,
            'roles' => $this->getRoleNames()->values(),
            'permissions' => $this->getDirectPermissions()->pluck('name')->values(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
