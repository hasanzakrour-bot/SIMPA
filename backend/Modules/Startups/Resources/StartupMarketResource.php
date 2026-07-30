<?php

declare(strict_types=1);

namespace Modules\Startups\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupMarketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'market_name' => $this->market_name,
            'entry_type' => $this->entry_type->value,
            'customer_segment' => $this->customer_segment,
            'estimated_size' => $this->estimated_size !== null ? (float) $this->estimated_size : null,
            'currency' => $this->currency,
            'priority' => $this->priority,
            'entry_strategy' => $this->entry_strategy,
            'status' => $this->status,
            'is_public' => $this->is_public,
            'country' => $this->whenLoaded('country'),
            'governorate' => $this->whenLoaded('governorate'),
            'city' => $this->whenLoaded('city'),
        ];
    }
}
