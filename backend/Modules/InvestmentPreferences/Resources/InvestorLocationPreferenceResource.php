<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class InvestorLocationPreferenceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'country' => $this->whenLoaded('country', fn (): array => [
                'id' => $this->country->id,
                'iso2' => $this->country->iso2,
                'name_ar' => $this->country->name_ar,
                'name_en' => $this->country->name_en,
            ]),
            'governorate' => $this->when($this->relationLoaded('governorate') && $this->governorate !== null, fn (): array => [
                'id' => $this->governorate->id,
                'name_ar' => $this->governorate->name_ar,
                'name_en' => $this->governorate->name_en,
            ]),
            'city' => $this->when($this->relationLoaded('city') && $this->city !== null, fn (): array => [
                'id' => $this->city->id,
                'name_ar' => $this->city->name_ar,
                'name_en' => $this->city->name_en,
            ]),
            'priority' => $this->when(isset($this->priority), (int) $this->priority),
        ];
    }
}
