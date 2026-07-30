<?php

declare(strict_types=1);

namespace Modules\Startups\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StartupMetricResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'metric_key' => $this->metric_key->value,
            'label' => $this->label,
            'value' => (float) $this->value,
            'unit' => $this->unit,
            'period_start' => $this->period_start?->toDateString(),
            'period_end' => $this->period_end?->toDateString(),
            'recorded_at' => $this->recorded_at->toISOString(),
            'is_public' => $this->is_public,
            'notes' => $this->notes,
        ];
    }
}
