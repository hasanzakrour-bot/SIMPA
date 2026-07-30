<?php

declare(strict_types=1);

namespace Modules\Matching\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class MatchSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'key' => $this->key?->value,
            'label_ar' => $this->label_ar,
            'label_en' => $this->label_en,
            'weight' => (float) $this->weight,
            'is_enabled' => (bool) $this->is_enabled,
            'sort_order' => (int) $this->sort_order,
            'configuration' => $this->configuration ?? [],
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
