<?php

declare(strict_types=1);

namespace Modules\Startups\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class FundingAllocationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category->value,
            'custom_label' => $this->custom_label,
            'percentage' => (float) $this->percentage,
            'amount' => (float) $this->amount,
        ];
    }
}
