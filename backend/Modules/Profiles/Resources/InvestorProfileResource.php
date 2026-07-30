<?php

declare(strict_types=1);

namespace Modules\Profiles\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class InvestorProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'investor_type' => $this->investor_type?->value ?? $this->investor_type,
            'investor_bio' => $this->investor_bio,
            'investment_years_experience' => $this->investment_years_experience,
            'expertise_areas' => $this->expertise_areas,
            'languages' => $this->languages,
            'total_investment_capacity' => $this->total_investment_capacity,
            'capacity_currency' => $this->capacity_currency,
            'represents_organization' => $this->represents_organization,
            'completion_percentage' => $this->completion_percentage,
        ];
    }
}
