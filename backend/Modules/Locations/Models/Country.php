<?php

declare(strict_types=1);

namespace Modules\Locations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Country extends Model
{
    protected $fillable = [
        'iso2', 'iso3', 'name_ar', 'name_en', 'phone_code', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function governorates(): HasMany
    {
        return $this->hasMany(Governorate::class);
    }

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }
}
