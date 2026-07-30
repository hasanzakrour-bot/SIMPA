<?php

declare(strict_types=1);

namespace Modules\Locations\Services;

use Illuminate\Database\Eloquent\Collection;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;

final class LocationQueryService
{
    public function countries(): Collection
    {
        return Country::query()
            ->where('is_active', true)
            ->orderBy('name_en')
            ->get();
    }

    public function governorates(Country $country): Collection
    {
        return Governorate::query()
            ->where('country_id', $country->id)
            ->where('is_active', true)
            ->orderBy('name_en')
            ->get();
    }

    public function cities(Governorate $governorate): Collection
    {
        return City::query()
            ->where('governorate_id', $governorate->id)
            ->where('is_active', true)
            ->orderBy('name_en')
            ->get();
    }
}
