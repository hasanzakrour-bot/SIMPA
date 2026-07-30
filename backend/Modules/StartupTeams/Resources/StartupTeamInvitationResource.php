<?php

declare(strict_types=1);

namespace Modules\StartupTeams\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupTeamInvitationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'email'=>$this->email,
            'expires_at'=>$this->expires_at->toISOString(),
            'accepted_at'=>$this->accepted_at?->toISOString(),
            'revoked_at'=>$this->revoked_at?->toISOString(),
            'usable'=>$this->isUsable(),
        ];
    }
}
