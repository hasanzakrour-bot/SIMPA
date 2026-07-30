<?php

declare(strict_types=1);

namespace Modules\Matching\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class MatchScoreDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'criterion' => $this->criterion_key?->value,
            'raw_score' => (float) $this->raw_score,
            'weight' => (float) $this->weight,
            'weighted_score' => (float) $this->weighted_score,
            'status' => $this->status?->value,
            'explanation_ar' => $this->explanation_ar,
            'explanation_en' => $this->explanation_en,
            'evidence' => $this->evidence ?? [],
        ];
    }
}
