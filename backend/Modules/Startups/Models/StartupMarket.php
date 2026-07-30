<?php

declare(strict_types=1);

namespace Modules\Startups\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Locations\Models\City;
use Modules\Locations\Models\Country;
use Modules\Locations\Models\Governorate;
use Modules\Startups\Enums\MarketEntryType;

final class StartupMarket extends Model
{
    protected $fillable = ['startup_project_id','country_id','governorate_id','city_id','market_name','entry_type','customer_segment','estimated_size','currency','priority','entry_strategy','status','is_public'];
    protected $casts = ['entry_type'=>MarketEntryType::class,'estimated_size'=>'decimal:2','is_public'=>'boolean'];
    public function project(): BelongsTo { return $this->belongsTo(StartupProject::class, 'startup_project_id'); }
    public function country(): BelongsTo { return $this->belongsTo(Country::class); }
    public function governorate(): BelongsTo { return $this->belongsTo(Governorate::class); }
    public function city(): BelongsTo { return $this->belongsTo(City::class); }
}
