<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;

final class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $syria = Country::query()->updateOrCreate(
            ['iso2' => 'SY'],
            ['iso3' => 'SYR', 'name_ar' => 'سوريا', 'name_en' => 'Syria', 'phone_code' => '+963', 'is_active' => true]
        );

        $damascus = Governorate::query()->updateOrCreate(
            ['country_id' => $syria->id, 'name_en' => 'Damascus'],
            ['code' => 'DAM', 'name_ar' => 'دمشق', 'is_active' => true]
        );

        City::query()->updateOrCreate(
            ['governorate_id' => $damascus->id, 'name_en' => 'Damascus'],
            ['country_id' => $syria->id, 'name_ar' => 'دمشق', 'is_active' => true]
        );

        $aleppo = Governorate::query()->updateOrCreate(
            ['country_id' => $syria->id, 'name_en' => 'Aleppo'],
            ['code' => 'ALP', 'name_ar' => 'حلب', 'is_active' => true]
        );

        City::query()->updateOrCreate(
            ['governorate_id' => $aleppo->id, 'name_en' => 'Aleppo'],
            ['country_id' => $syria->id, 'name_ar' => 'حلب', 'is_active' => true]
        );

        $poland = Country::query()->updateOrCreate(
            ['iso2' => 'PL'],
            ['iso3' => 'POL', 'name_ar' => 'بولندا', 'name_en' => 'Poland', 'phone_code' => '+48', 'is_active' => true]
        );

        $mazovia = Governorate::query()->updateOrCreate(
            ['country_id' => $poland->id, 'name_en' => 'Masovian'],
            ['code' => 'MAZ', 'name_ar' => 'مازوفيا', 'is_active' => true]
        );

        City::query()->updateOrCreate(
            ['governorate_id' => $mazovia->id, 'name_en' => 'Warsaw'],
            ['country_id' => $poland->id, 'name_ar' => 'وارسو', 'is_active' => true]
        );
    }
}
