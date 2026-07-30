<?php

declare(strict_types=1);

namespace Modules\Startups\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupCompetitorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'competitor_type' => $this->competitor_type->value,
            'website_url' => $this->website_url,
            'strengths' => $this->strengths,
            'weaknesses' => $this->weaknesses,
            'differentiation' => $this->differentiation,
            'estimated_market_share' => $this->estimated_market_share !== null ? (float) $this->estimated_market_share : null,
            'is_public' => $this->is_public,
            'sort_order' => $this->sort_order,
        ];
    }
}
