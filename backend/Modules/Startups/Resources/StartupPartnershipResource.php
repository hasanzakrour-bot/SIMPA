<?php

declare(strict_types=1);

namespace Modules\Startups\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupPartnershipResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'partner_name' => $this->partner_name,
            'partner_type' => $this->partner_type,
            'status' => $this->status->value,
            'website_url' => $this->website_url,
            'started_at' => $this->started_at?->toDateString(),
            'ended_at' => $this->ended_at?->toDateString(),
            'summary' => $this->summary,
            'value_provided' => $this->value_provided,
            'strategic_value' => $this->strategic_value,
            'is_public' => $this->is_public,
        ];
    }
}
