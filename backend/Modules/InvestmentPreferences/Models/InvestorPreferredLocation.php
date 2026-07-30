<?php

declare(strict_types=1);

namespace Modules\InvestmentPreferences\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;

final class InvestorPreferredLocation extends Model
{
    protected $fillable = ['investor_preference_id','country_id','governorate_id','city_id','priority'];
    protected $casts = ['priority' => 'integer'];
    public function preference(): BelongsTo { return $this->belongsTo(InvestorPreference::class, 'investor_preference_id'); }
    public function country(): BelongsTo { return $this->belongsTo(Country::class); }
    public function governorate(): BelongsTo { return $this->belongsTo(Governorate::class); }
    public function city(): BelongsTo { return $this->belongsTo(City::class); }
}
