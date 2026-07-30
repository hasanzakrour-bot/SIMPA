<?php

declare(strict_types=1);

namespace Modules\Startups\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Categories\Resources\StartupCategoryResource;

final class StartupProjectSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name_ar' => $this->name_ar,
            'name_en' => $this->name_en,
            'display_name' => $request->header('Accept-Language', 'ar') === 'en'
                ? ($this->name_en ?: $this->name_ar)
                : $this->name_ar,
            'tagline' => $this->tagline,
            'short_description' => $this->short_description,
            'project_type' => $this->project_type->value,
            'stage' => $this->stage->value,
            'status' => $this->status->value,
            'completion_percentage' => $this->completion_percentage,
            'profile_completion_score' => $this->profile_completion_score,
            'primary_category' => new StartupCategoryResource($this->whenLoaded('primaryCategory')),
            'location' => [
                'country' => $this->country?->name_en,
                'governorate' => $this->governorate?->name_en,
                'city' => $this->city?->name_en,
            ],
            'funding' => $this->whenLoaded('fundingRequest', fn (): ?array => $this->fundingRequest === null ? null : [
                'amount_requested' => (float) $this->fundingRequest->amount_requested,
                'currency' => $this->fundingRequest->currency,
                'round_type' => $this->fundingRequest->round_type->value,
                'equity_offered_percentage' => $this->fundingRequest->equity_offered_percentage !== null
                    ? (float) $this->fundingRequest->equity_offered_percentage
                    : null,
                'equity_negotiable' => $this->fundingRequest->equity_negotiable,
            ]),
            'is_featured' => $this->is_featured,
            'published_at' => $this->published_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
