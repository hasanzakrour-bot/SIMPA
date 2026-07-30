<?php

declare(strict_types=1);

namespace Modules\Locations\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class CountryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'iso2' => $this->iso2,
            'iso3' => $this->iso3,
            'name_ar' => $this->name_ar,
            'name_en' => $this->name_en,
            'phone_code' => $this->phone_code,
        ];
    }
}
